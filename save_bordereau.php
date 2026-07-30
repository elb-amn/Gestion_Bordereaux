<?php
session_start();
require_once "config/database.php";
require_once "includes/history.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_POST['id_bordereau'] ?? 0);

if ($id <= 0) {
    die("Bordereau invalide.");
}

$stmt = $pdo->prepare("
    SELECT *
    FROM bordereaux
    WHERE id_bordereau = :id
");
$stmt->execute([":id" => $id]);
$bordereau = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$bordereau) {
    die("Bordereau introuvable.");
}

$stmt = $pdo->prepare("
    UPDATE bordereaux
    SET statut = 'enregistre',
        date_enregistrement = NOW()
    WHERE id_bordereau = :id
");

$stmt->execute([":id" => $id]);

ajouterHistorique(
    $pdo,
    "Enregistrement bordereau",
    "Bordereau " . $bordereau['numero_bordereau'] . " enregistré.",
    $bordereau['organisme'],
    $id
);

$retour = ($_SESSION['role'] ?? '') === 'admin'
    ? "admin/dashboard.php?save=success"
    : "user/dashboard.php?save=success";

header("Location: " . $retour);
exit;