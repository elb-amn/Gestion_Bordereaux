<?php
function ajouterHistorique($pdo, $typeAction, $description, $organisme = null, $idBordereau = null) {
    $prenom     = $_SESSION['prenom'] ?? '';
    $nom        = $_SESSION['nom']    ?? '';
    $utilisateur = trim("$prenom $nom") ?: ($_SESSION['email'] ?? $_SESSION['user_nom'] ?? 'Utilisateur');

    $stmt = $pdo->prepare("
        INSERT INTO historique_baf
        (type_action, description, utilisateur, organisme, id_bordereau)
        VALUES
        (:type_action, :description, :utilisateur, :organisme, :id_bordereau)
    ");

    $stmt->execute([
        ":type_action" => $typeAction,
        ":description" => $description,
        ":utilisateur" => $utilisateur,
        ":organisme" => $organisme,
        ":id_bordereau" => $idBordereau
    ]);
}