<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

session_start();
require_once "../config/database.php";

$data = json_decode(file_get_contents("php://input"));

if (empty($data->email) || empty($data->password)) {
    echo json_encode(["success" => false, "message" => "Donnees incompletes."]);
    exit;
}

$query = "SELECT u.*, o.nom_organisme
          FROM utilisateurs u
          LEFT JOIN organismes o ON u.id_organisme = o.id_organisme
          WHERE u.email = :email
          LIMIT 1";

$stmt = $pdo->prepare($query);
$stmt->execute([":email" => $data->email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && $data->password === $user['mot_de_passe']) {
    $_SESSION['user_id'] = $user['id_utilisateur'];
    $_SESSION['nom'] = $user['nom'];
    $_SESSION['prenom'] = $user['prenom'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['organisme_id'] = $user['id_organisme'];
    $_SESSION['organisme'] = $user['nom_organisme'];

    echo json_encode([
        "success" => true,
        "message" => "Connexion reussie",
        "role" => $user['role'],
        "organisme" => $user['nom_organisme']
    ]);
} else {
    echo json_encode(["success" => false, "message" => "Email ou mot de passe incorrect."]);
}