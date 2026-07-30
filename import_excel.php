<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

require 'vendor/autoload.php';
require_once "config/database.php";

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;

function normaliserOrganisme($organisme) {
    $organisme = strtoupper(trim($organisme));

    if ($organisme === 'AMO' || $organisme === 'AMO TADAMON') {
        return 'AMO TADAMON';
    }

    if ($organisme === 'CNSS') {
        return 'CNSS';
    }

    return 'CNOPS';
}

function convertExcelDate($value) {
    if ($value === null || $value === '') {
        return null;
    }

    if ($value instanceof DateTime) {
        return $value->format('Y-m-d');
    }

    if (is_numeric($value)) {
        return Date::excelToDateTimeObject($value)->format('Y-m-d');
    }

    $value = trim((string)$value);
    $formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'm/d/Y'];

    foreach ($formats as $format) {
        $date = DateTime::createFromFormat($format, $value);

        if ($date && $date->format($format) === $value) {
            return $date->format('Y-m-d');
        }
    }

    $timestamp = strtotime(str_replace('/', '-', $value));

    return $timestamp ? date('Y-m-d', $timestamp) : null;
}

function convertMontant($value) {
    if ($value === null || $value === '') {
        return 0;
    }

    $value = trim((string)$value);
    $value = str_replace([" ", "\xc2\xa0"], "", $value);
    $value = str_replace(",", ".", $value);

    return is_numeric($value) ? (float)$value : 0;
}

function calculerDelaiDepuisSortie($dateSortie) {
    if (empty($dateSortie)) {
        return [
            "jours" => 0,
            "statut" => "normal"
        ];
    }

    $sortie = new DateTime($dateSortie);
    $today = new DateTime();

    if ($sortie > $today) {
        return [
            "jours" => 0,
            "statut" => "normal"
        ];
    }

    $jours = $sortie->diff($today)->days;

    if ($jours > 90) {
        return [
            "jours" => $jours,
            "statut" => "risque_rejet"
        ];
    }

    if ($jours > 60) {
        return [
            "jours" => $jours,
            "statut" => "risque_retard"
        ];
    }

    if ($jours > 45) {
        return [
            "jours" => $jours,
            "statut" => "alerte_45"
        ];
    }

    return [
        "jours" => $jours,
        "statut" => "normal"
    ];
}

function typePrestationParOrganisme($organisme) {
    if ($organisme === 'CNOPS') {
        return 'HDJ';
    }

    if ($organisme === 'CNSS') {
        return 'AMO';
    }

    if ($organisme === 'AMO TADAMON') {
        return 'AMO';
    }

    return 'HDJ';
}

function genererNumeroBordereau($organisme, $index) {
    $prefix = preg_replace('/[^A-Z0-9]/', '', strtoupper($organisme));

    return $prefix . '-' . date('Ymd-His') . '-' . str_pad($index, 3, '0', STR_PAD_LEFT);
}

if (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] !== UPLOAD_ERR_OK) {
    die("Erreur lors de l'importation du fichier Excel.");
}

$isAdmin = ($_SESSION['role'] ?? '') === 'admin';

if ($isAdmin) {
    $organisme = normaliserOrganisme($_POST['organisme'] ?? 'CNOPS');
} else {
    $organisme = normaliserOrganisme($_SESSION['organisme'] ?? 'CNOPS');
}

$fileTmpPath = $_FILES['excel_file']['tmp_name'];
$fileName = $_FILES['excel_file']['name'];

$count = 0;
$errors = 0;
$montantTotalImport = 0;
$userId = $_SESSION['user_id'] ?? null;

try {
    $pdo->beginTransaction();

    $stmtImport = $pdo->prepare("
        INSERT INTO imports_excel
        (nom_fichier, nombre_patients, nombre_erreurs, montant_total, organisme, statut, id_utilisateur)
        VALUES
        (:nom, 0, 0, 0, :organisme, 'success', :user_id)
    ");

    $stmtImport->execute([
        ":nom" => $fileName,
        ":organisme" => $organisme,
        ":user_id" => $userId
    ]);

    $idImport = $pdo->lastInsertId();

    $spreadsheet = IOFactory::load($fileTmpPath);
    $sheet = $spreadsheet->getActiveSheet();
    $rows = $sheet->toArray();

    for ($i = 1; $i < count($rows); $i++) {
        $row = $rows[$i];

        $indexPatient = trim((string)($row[0] ?? ''));
        $referenceFacture = trim((string)($row[9] ?? ''));

        if ($indexPatient === '' || $referenceFacture === '') {
            $errors++;
            continue;
        }

        $dateEntree = convertExcelDate($row[5] ?? null);
        $dateSortie = convertExcelDate($row[6] ?? null);
        $delai = calculerDelaiDepuisSortie($dateSortie);

        $montantTotal = convertMontant($row[10] ?? 0);
        $montantOrganisme = convertMontant($row[11] ?? 0);
        $partAdherent = convertMontant($row[12] ?? 0);

        $montantTotalImport += $montantTotal;

        $sql = "
            INSERT INTO patients_cnops
            (
                index_patient,
                adherents,
                beneficiaires,
                affiliations,
                immat,
                date_entree,
                date_sortie,
                service_entree,
                service_sortie,
                reference_facture,
                montant_total,
                montant_organisme,
                part_adherent,
                organisme,
                id_utilisateur,
                id_import,
                delai_jours,
                statut_delai,
                statut_dossier
            )
            VALUES
            (
                :index_patient,
                :adherents,
                :beneficiaires,
                :affiliations,
                :immat,
                :date_entree,
                :date_sortie,
                :service_entree,
                :service_sortie,
                :reference_facture,
                :montant_total,
                :montant_organisme,
                :part_adherent,
                :organisme,
                :id_utilisateur,
                :id_import,
                :delai_jours,
                :statut_delai,
                'en_attente'
            )
            ON DUPLICATE KEY UPDATE
                index_patient = VALUES(index_patient),
                adherents = VALUES(adherents),
                beneficiaires = VALUES(beneficiaires),
                affiliations = VALUES(affiliations),
                immat = VALUES(immat),
                date_entree = VALUES(date_entree),
                date_sortie = VALUES(date_sortie),
                service_entree = VALUES(service_entree),
                service_sortie = VALUES(service_sortie),
                montant_total = VALUES(montant_total),
                montant_organisme = VALUES(montant_organisme),
                part_adherent = VALUES(part_adherent),
                organisme = VALUES(organisme),
                id_utilisateur = VALUES(id_utilisateur),
                id_import = VALUES(id_import),
                delai_jours = VALUES(delai_jours),
                statut_delai = VALUES(statut_delai),
                statut_dossier = VALUES(statut_dossier)
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ":index_patient" => $indexPatient,
            ":adherents" => trim((string)($row[1] ?? '')),
            ":beneficiaires" => trim((string)($row[2] ?? '')),
            ":affiliations" => trim((string)($row[3] ?? '')),
            ":immat" => trim((string)($row[4] ?? '')),
            ":date_entree" => $dateEntree,
            ":date_sortie" => $dateSortie,
            ":service_entree" => trim((string)($row[7] ?? '')),
            ":service_sortie" => trim((string)($row[8] ?? '')),
            ":reference_facture" => $referenceFacture,
            ":montant_total" => $montantTotal,
            ":montant_organisme" => $montantOrganisme,
            ":part_adherent" => $partAdherent,
            ":organisme" => $organisme,
            ":id_utilisateur" => $userId,
            ":id_import" => $idImport,
            ":delai_jours" => $delai["jours"],
            ":statut_delai" => $delai["statut"]
        ]);

        $count++;
    }

    $stmtUpdateImport = $pdo->prepare("
        UPDATE imports_excel
        SET nombre_patients = :patients,
            nombre_erreurs = :erreurs,
            montant_total = :montant,
            statut = :statut
        WHERE id_import = :id_import
    ");

    $stmtUpdateImport->execute([
        ":patients" => $count,
        ":erreurs" => $errors,
        ":montant" => $montantTotalImport,
        ":statut" => $errors > 0 ? 'error' : 'success',
        ":id_import" => $idImport
    ]);

    $stmtPatients = $pdo->prepare("
        SELECT *
        FROM patients_cnops
        WHERE id_import = :id_import
        AND organisme = :organisme
        ORDER BY
            CASE
                WHEN statut_delai = 'risque_rejet' THEN 1
                WHEN statut_delai = 'risque_retard' THEN 2
                WHEN statut_delai = 'alerte_45' THEN 3
                ELSE 4
            END,
            date_sortie ASC
    ");

    $stmtPatients->execute([
        ":id_import" => $idImport,
        ":organisme" => $organisme
    ]);

    $patients = $stmtPatients->fetchAll(PDO::FETCH_ASSOC);

    if (empty($patients)) {
        throw new Exception("Aucun patient trouvé pour cet import. Vérifie le fichier Excel.");
    }

    $groupes = array_chunk($patients, 10);
    $typePrestation = typePrestationParOrganisme($organisme);

    foreach ($groupes as $index => $groupe) {
        $numero = genererNumeroBordereau($organisme, $index + 1);

        $total = 0;
        $partOrganisme = 0;
        $partAdherent = 0;

        foreach ($groupe as $patient) {
            $total += (float)$patient['montant_total'];
            $partOrganisme += (float)$patient['montant_organisme'];
            $partAdherent += (float)$patient['part_adherent'];
        }

        $stmtBordereau = $pdo->prepare("
            INSERT INTO bordereaux
            (
                numero_bordereau,
                organisme,
                type_prestation,
                exercice,
                nombre_dossiers,
                montant_total,
                montant_organisme,
                part_adherent,
                statut,
                id_utilisateur,
                id_import
            )
            VALUES
            (
                :numero,
                :organisme,
                :type_prestation,
                :exercice,
                :nombre_dossiers,
                :montant_total,
                :montant_organisme,
                :part_adherent,
                'brouillon',
                :id_utilisateur,
                :id_import
            )
        ");

        $stmtBordereau->execute([
            ":numero" => $numero,
            ":organisme" => $organisme,
            ":type_prestation" => $typePrestation,
            ":exercice" => date('Y'),
            ":nombre_dossiers" => count($groupe),
            ":montant_total" => $total,
            ":montant_organisme" => $partOrganisme,
            ":part_adherent" => $partAdherent,
            ":id_utilisateur" => $userId,
            ":id_import" => $idImport
        ]);

        $idBordereau = $pdo->lastInsertId();

        foreach ($groupe as $ordre => $patient) {
            $stmtLigne = $pdo->prepare("
                INSERT INTO bordereau_lignes
                (
                    id_bordereau,
                    id_patient,
                    ordre_ligne,
                    delai_jours,
                    statut_delai
                )
                VALUES
                (
                    :id_bordereau,
                    :id_patient,
                    :ordre_ligne,
                    :delai_jours,
                    :statut_delai
                )
            ");

            $stmtLigne->execute([
                ":id_bordereau" => $idBordereau,
                ":id_patient" => $patient['id_patient'],
                ":ordre_ligne" => $ordre + 1,
                ":delai_jours" => $patient['delai_jours'],
                ":statut_delai" => $patient['statut_delai']
            ]);
        }
    }

    $pdo->commit();

    header(
        "Location: import_result.php?id_import=" . urlencode($idImport) .
        "&organisme=" . urlencode($organisme)
    );
    exit;

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    die("Erreur lecture Excel : " . $e->getMessage());
}