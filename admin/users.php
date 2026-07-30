<?php
require_once "../includes/auth.php";
requireAdmin();
require_once "../config/database.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role, id_organisme)
                               VALUES (:nom, :prenom, :email, :mot_de_passe, :role, :id_organisme)");
        $stmt->execute([
            ":nom" => $_POST['nom'],
            ":prenom" => $_POST['prenom'],
            ":email" => $_POST['email'],
            ":mot_de_passe" => $_POST['mot_de_passe'],
            ":role" => $_POST['role'],
            ":id_organisme" => $_POST['id_organisme'] ?: null
        ]);
    }

    if ($action === 'update') {
        $stmt = $pdo->prepare("UPDATE utilisateurs
                               SET nom=:nom, prenom=:prenom, email=:email, role=:role, id_organisme=:id_organisme
                               WHERE id_utilisateur=:id");
        $stmt->execute([
            ":nom" => $_POST['nom'],
            ":prenom" => $_POST['prenom'],
            ":email" => $_POST['email'],
            ":role" => $_POST['role'],
            ":id_organisme" => $_POST['id_organisme'] ?: null,
            ":id" => $_POST['id_utilisateur']
        ]);
    }

    if ($action === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM utilisateurs WHERE id_utilisateur=:id");
        $stmt->execute([":id" => $_POST['id_utilisateur']]);
    }

    header("Location: users.php");
    exit;
}

$users = $pdo->query("SELECT u.*, o.nom_organisme
                      FROM utilisateurs u
                      LEFT JOIN organismes o ON u.id_organisme = o.id_organisme
                      ORDER BY u.id_utilisateur DESC")->fetchAll(PDO::FETCH_ASSOC);

$organismes = $pdo->query("SELECT * FROM organismes ORDER BY nom_organisme")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Utilisateurs</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen p-8">
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-slate-800">Gestion utilisateurs</h1>
            <p class="text-slate-500">Creation, modification, suppression et attribution des roles.</p>
        </div>
        <a href="dashboard.php" class="bg-slate-800 text-white px-4 py-2 rounded-lg">Retour dashboard</a>
    </div>

    <form method="POST" class="bg-white p-6 rounded-xl shadow mb-8 grid md:grid-cols-7 gap-3">
        <input type="hidden" name="action" value="create">
        <input name="nom" class="border px-3 py-2 rounded-lg" placeholder="Nom" required>
        <input name="prenom" class="border px-3 py-2 rounded-lg" placeholder="Prenom" required>
        <input name="email" type="email" class="border px-3 py-2 rounded-lg" placeholder="Email" required>
        <input name="mot_de_passe" class="border px-3 py-2 rounded-lg" placeholder="Mot de passe" required>
        <select name="role" class="border px-3 py-2 rounded-lg">
            <option value="user">Utilisateur</option>
            <option value="admin">Admin</option>
        </select>
        <select name="id_organisme" class="border px-3 py-2 rounded-lg">
            <option value="">Aucun organisme</option>
            <?php foreach ($organismes as $org): ?>
                <option value="<?= $org['id_organisme'] ?>"><?= htmlspecialchars($org['nom_organisme']) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="bg-blue-600 text-white rounded-lg">Ajouter</button>
    </form>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-100">
                <tr>
                    <th class="p-3 text-left">Nom</th>
                    <th class="p-3 text-left">Prenom</th>
                    <th class="p-3 text-left">Email</th>
                    <th class="p-3 text-left">Role</th>
                    <th class="p-3 text-left">Organisme</th>
                    <th class="p-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $u): ?>
                <tr class="border-t">
                    <form method="POST">
                        <input type="hidden" name="id_utilisateur" value="<?= $u['id_utilisateur'] ?>">
                        <td class="p-3"><input name="nom" value="<?= htmlspecialchars($u['nom']) ?>" class="border px-2 py-1 rounded"></td>
                        <td class="p-3"><input name="prenom" value="<?= htmlspecialchars($u['prenom']) ?>" class="border px-2 py-1 rounded"></td>
                        <td class="p-3"><input name="email" value="<?= htmlspecialchars($u['email']) ?>" class="border px-2 py-1 rounded"></td>
                        <td class="p-3">
                            <select name="role" class="border px-2 py-1 rounded">
                                <option value="user" <?= $u['role'] === 'user' ? 'selected' : '' ?>>user</option>
                                <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
                            </select>
                        </td>
                        <td class="p-3">
                            <select name="id_organisme" class="border px-2 py-1 rounded">
                                <option value="">Aucun</option>
                                <?php foreach ($organismes as $org): ?>
                                    <option value="<?= $org['id_organisme'] ?>" <?= $u['id_organisme'] == $org['id_organisme'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($org['nom_organisme']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td class="p-3 flex gap-2">
                            <button name="action" value="update" class="bg-emerald-600 text-white px-3 py-1 rounded">Modifier</button>
                            <button name="action" value="delete" onclick="return confirm('Supprimer cet utilisateur ?')" class="bg-red-600 text-white px-3 py-1 rounded">Supprimer</button>
                        </td>
                    </form>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>