<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_POST['id_bordereau'] ?? 0);
$dateEnvoi = $_POST['date_envoi'] ?? null;

if ($id <= 0) {
    die("Bordereau invalide.");
}

$stmt = $pdo->prepare("
    UPDATE bordereaux
    SET date_envoi = :date_envoi
    WHERE id_bordereau = :id
");

$stmt->execute([
    ":date_envoi" => $dateEnvoi ?: null,
    ":id" => $id
]);

$retour = ($_SESSION['role'] ?? '') === 'admin'
    ? "admin/dashboard.php"
    : "user/dashboard.php";

header("Location: " . $retour);
exit;