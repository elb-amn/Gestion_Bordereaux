<?php
session_start();
require_once "config/database.php";
require_once "includes/history.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_POST['id_bordereau'] ?? 0);
$statut = $_POST['statut'] ?? '';
$dateReponse = $_POST['date_reponse'] ?? null;
$motifRejet = trim($_POST['motif_rejet'] ?? '');

$statutsAutorises = ['brouillon', 'enregistre', 'envoye', 'accepte', 'rejete', 'en_attente'];

if ($id <= 0 || !in_array($statut, $statutsAutorises)) {
    die("Données invalides.");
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
    SET statut = :statut,
        date_reponse = :date_reponse,
        motif_rejet = :motif_rejet
    WHERE id_bordereau = :id
");

$stmt->execute([
    ":statut" => $statut,
    ":date_reponse" => $dateReponse ?: null,
    ":motif_rejet" => $motifRejet ?: null,
    ":id" => $id
]);

ajouterHistorique(
    $pdo,
    "Modification statut",
    "Statut du bordereau " . $bordereau['numero_bordereau'] . " changé en " . $statut . ".",
    $bordereau['organisme'],
    $id
);

$retour = ($_SESSION['role'] ?? '') === 'admin'
    ? "admin/dashboard.php?statut=updated"
    : "user/dashboard.php?statut=updated";

header("Location: " . $retour);
exit;