<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$isAdmin = ($_SESSION['role'] ?? '') === 'admin';
$organisme = $_SESSION['organisme'] ?? '';

if ($isAdmin) {
    $stmt = $pdo->query("SELECT * FROM bordereaux ORDER BY date_creation DESC");
} else {
    $stmt = $pdo->prepare("SELECT * FROM bordereaux WHERE organisme = :organisme ORDER BY date_creation DESC");
    $stmt->execute([":organisme" => $organisme]);
}

$bordereaux = $isAdmin ? $stmt->fetchAll(PDO::FETCH_ASSOC) : $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des bordereaux</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen p-8">

<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-slate-800">Bordereaux enregistrés</h1>
            <p class="text-slate-500">Historique des bordereaux générés et enregistrés.</p>
        </div>

        <a href="<?= $isAdmin ? 'admin/dashboard.php' : 'user/dashboard.php' ?>"
           class="bg-slate-800 text-white px-4 py-2 rounded-lg">
            Retour dashboard
        </a>
    </div>

    <?php if (isset($_GET['save']) && $_GET['save'] === 'success'): ?>
        <div class="bg-green-100 text-green-700 border border-green-300 p-4 rounded-lg mb-6">
            Bordereau enregistré avec succès.
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-200">
                <tr>
                    <th class="p-3 text-left">N° Bordereau</th>
                    <th class="p-3 text-left">Organisme</th>
                    <th class="p-3 text-left">Date création</th>
                    <th class="p-3 text-left">Dossiers</th>
                    <th class="p-3 text-left">Montant total</th>
                    <th class="p-3 text-left">Statut</th>
                    <th class="p-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bordereaux as $b): ?>
                    <tr class="border-t">
                        <td class="p-3 font-bold"><?= htmlspecialchars($b['numero_bordereau']) ?></td>
                        <td class="p-3"><?= htmlspecialchars($b['organisme']) ?></td>
                        <td class="p-3"><?= htmlspecialchars($b['date_creation']) ?></td>
                        <td class="p-3"><?= htmlspecialchars($b['nombre_dossiers']) ?></td>
                        <td class="p-3"><?= number_format((float)$b['montant_total'], 2, ',', ' ') ?> DH</td>
                        <td class="p-3">
                            <?php if ($b['statut'] === 'enregistre'): ?>
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">Enregistré</span>
                            <?php else: ?>
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs">Brouillon</span>
                            <?php endif; ?>
                        </td>
                        <td class="p-3 flex gap-2">
                            <a href="bordereau_view.php?id=<?= $b['id_bordereau'] ?>"
                               class="bg-blue-600 text-white px-3 py-1 rounded">
                                Consulter
                            </a>

                            <a href="bordereau_view.php?id=<?= $b['id_bordereau'] ?>&print=1"
                               class="bg-slate-700 text-white px-3 py-1 rounded">
                                PDF
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($bordereaux)): ?>
                    <tr>
                        <td colspan="7" class="p-6 text-center text-slate-500">
                            Aucun bordereau trouvé.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>