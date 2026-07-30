<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    die("Bordereau invalide.");
}

$role = $_SESSION['role'] ?? 'user';
$userOrganisme = $_SESSION['organisme'] ?? '';

if ($role === 'admin') {
    $stmt = $pdo->prepare("SELECT * FROM bordereaux WHERE id_bordereau = :id");
    $stmt->execute([":id" => $id]);
} else {
    $stmt = $pdo->prepare("
        SELECT *
        FROM bordereaux
        WHERE id_bordereau = :id
        AND organisme = :organisme
    ");
    $stmt->execute([
        ":id" => $id,
        ":organisme" => $userOrganisme
    ]);
}

$bordereau = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$bordereau) {
    die("Bordereau introuvable ou accès refusé.");
}

$stmt = $pdo->prepare("
    SELECT p.*, bl.ordre_ligne, bl.delai_jours, bl.statut_delai
    FROM bordereau_lignes bl
    INNER JOIN patients_cnops p ON p.id_patient = bl.id_patient
    WHERE bl.id_bordereau = :id
    ORDER BY bl.ordre_ligne ASC
");
$stmt->execute([":id" => $id]);
$lignes = $stmt->fetchAll(PDO::FETCH_ASSOC);

function formatMontant($montant) {
    return number_format((float)$montant, 2, '.', '');
}

function formatDateSimple($date) {
    if (empty($date)) {
        return '';
    }

    return date('Y-m-d', strtotime($date));
}

function delaiClass($statut) {
    if ($statut === 'risque_rejet') {
        return 'delai-rouge-fonce';
    }

    if ($statut === 'risque_retard') {
        return 'delai-rouge';
    }

    if ($statut === 'alerte_45') {
        return 'delai-jaune';
    }

    return '';
}

function nombreEnLettres($nombre) {
    if (class_exists('NumberFormatter')) {
        $fmt = new NumberFormatter('fr_FR', NumberFormatter::SPELLOUT);
        return strtoupper($fmt->format($nombre));
    }
    return number_format((float)$nombre, 2, '.', '') . " DH";
}

function montantEnLettres($montant) {
    $dirhams = floor($montant);
    $centimes = round(($montant - $dirhams) * 100);

    $texte = nombreEnLettres($dirhams) . " DIRHAMS";

    if ($centimes > 0) {
        $texte .= " ET " . nombreEnLettres($centimes) . " CENTIMES";
    }

    return $texte;
}

$isAdmin = ($role === 'admin');
$isEdit = $isAdmin && (isset($_GET['edit']) && $_GET['edit'] == 1);

$retourDashboard = ($role === 'admin') ? "admin/dashboard.php" : "user/dashboard.php";

$organisme = strtoupper(trim($bordereau['organisme']));

if ($organisme === 'CNOPS') {
    $template = "templates/bordereau_cnops.php";
} elseif ($organisme === 'CNSS') {
    $template = "templates/bordereau_cnss.php";
} else {
    die("Le modèle du bordereau pour cet organisme n'est pas encore créé.");
}

require $template;