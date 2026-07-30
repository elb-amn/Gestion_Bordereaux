<?php
session_start();
require_once "config/database.php";
require_once "includes/auth.php";
require_once "includes/history.php";

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: admin/dashboard.php");
    exit;
}

$idBordereau = intval($_POST['id_bordereau'] ?? 0);

if ($idBordereau <= 0) {
    die("Bordereau invalide.");
}

$numeroBordereau = trim($_POST['numero_bordereau'] ?? '');
$typePrestation = trim($_POST['type_prestation'] ?? '');
$exercice = trim($_POST['exercice'] ?? '');
$organisme = trim($_POST['organisme'] ?? '');
$patients = $_POST['patients'] ?? [];

if ($numeroBordereau === '') {
    die("Numéro de bordereau obligatoire.");
}

try {
    $totalMontant = 0;
    $totalOrganisme = 0;
    $totalAdherent = 0;

    $stmtPatient = $pdo->prepare("
        UPDATE patients_cnops SET
            index_patient = :index_patient,
            adherents = :adherents,
            beneficiaires = :beneficiaires,
            affiliations = :affiliations,
            immat = :immat,
            date_entree = :date_entree,
            date_sortie = :date_sortie,
            service_entree = :service_entree,
            service_sortie = :service_sortie,
            reference_facture = :reference_facture,
            montant_total = :montant_total,
            montant_organisme = :montant_organisme,
            part_adherent = :part_adherent
        WHERE id_patient = :id_patient
    ");

    foreach ($patients as $idPatient => $pData) {
        $idPatient = intval($idPatient);
        if ($idPatient <= 0) continue;

        $mTotal = floatval($pData['montant_total'] ?? 0);
        $mOrg = floatval($pData['montant_organisme'] ?? 0);
        $pAdh = floatval($pData['part_adherent'] ?? 0);

        $totalMontant += $mTotal;
        $totalOrganisme += $mOrg;
        $totalAdherent += $pAdh;

        $dateEntree = !empty($pData['date_entree']) ? $pData['date_entree'] : null;
        $dateSortie = !empty($pData['date_sortie']) ? $pData['date_sortie'] : null;

        $stmtPatient->execute([
            ":index_patient" => trim($pData['index_patient'] ?? ''),
            ":adherents" => trim($pData['adherents'] ?? ''),
            ":beneficiaires" => trim($pData['beneficiaires'] ?? ''),
            ":affiliations" => trim($pData['affiliations'] ?? ''),
            ":immat" => trim($pData['immat'] ?? ''),
            ":date_entree" => $dateEntree,
            ":date_sortie" => $dateSortie,
            ":service_entree" => trim($pData['service_entree'] ?? ''),
            ":service_sortie" => trim($pData['service_sortie'] ?? ''),
            ":reference_facture" => trim($pData['reference_facture'] ?? ''),
            ":montant_total" => $mTotal,
            ":montant_organisme" => $mOrg,
            ":part_adherent" => $pAdh,
            ":id_patient" => $idPatient
        ]);
    }

    $stmtBordereau = $pdo->prepare("
        UPDATE bordereaux SET
            numero_bordereau = :numero_bordereau,
            type_prestation = :type_prestation,
            exercice = :exercice,
            organisme = :organisme,
            montant_total = :montant_total,
            montant_organisme = :montant_organisme,
            part_adherent = :part_adherent
        WHERE id_bordereau = :id_bordereau
    ");

    $stmtBordereau->execute([
        ":numero_bordereau" => $numeroBordereau,
        ":type_prestation" => $typePrestation,
        ":exercice" => $exercice,
        ":organisme" => $organisme,
        ":montant_total" => $totalMontant,
        ":montant_organisme" => $totalOrganisme,
        ":part_adherent" => $totalAdherent,
        ":id_bordereau" => $idBordereau
    ]);

    ajouterHistorique(
        $pdo,
        "Modification bordereau",
        "Bordereau " . $numeroBordereau . " modifié par l'administrateur.",
        $organisme,
        $idBordereau
    );

    header("Location: bordereau_view.php?id=" . $idBordereau . "&updated=success");
    exit;

} catch (Exception $e) {
    die("Erreur lors de la mise à jour : " . $e->getMessage());
}
