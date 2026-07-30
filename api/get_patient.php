<?php
header("Content-Type: application/json; charset=UTF-8");
session_start();
require_once "../config/database.php";

$reference_facture = trim($_GET['reference_facture'] ?? '');

if ($reference_facture === '') {
    echo json_encode(["success" => false, "message" => "Numéro de facture vide"]);
    exit;
}

$isAdmin = ($_SESSION['role'] ?? '') === 'admin';

if ($isAdmin) {
    $organisme = $_GET['organisme'] ?? '';
} else {
    $organisme = $_SESSION['organisme'] ?? '';
}

if ($isAdmin && $organisme === '') {
    $sql = "SELECT * FROM patients_cnops
            WHERE TRIM(reference_facture) = :reference_facture
            LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([":reference_facture" => $reference_facture]);
} else {
    $sql = "SELECT * FROM patients_cnops
            WHERE TRIM(reference_facture) = :reference_facture
            AND organisme = :organisme
            LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":reference_facture" => $reference_facture,
        ":organisme" => $organisme
    ]);
}

$patient = $stmt->fetch(PDO::FETCH_ASSOC);

if ($patient) {
    echo json_encode(["success" => true, "patient" => $patient]);
} else {
    echo json_encode(["success" => false, "message" => "Facture introuvable pour cet organisme."]);
}