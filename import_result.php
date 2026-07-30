<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$idImport = intval($_GET['id_import'] ?? 0);
$organisme = $_GET['organisme'] ?? ($_SESSION['organisme'] ?? 'CNOPS');

if ($idImport <= 0) {
    die("Import introuvable.");
}

$stmt = $pdo->prepare("
    SELECT *
    FROM bordereaux
    WHERE id_import = :id_import
    AND organisme = :organisme
    ORDER BY id_bordereau ASC
");

$stmt->execute([
    ":id_import" => $idImport,
    ":organisme" => $organisme
]);

$bordereaux = $stmt->fetchAll(PDO::FETCH_ASSOC);

$retourDashboard = ($_SESSION['role'] ?? '') === 'admin'
    ? "admin/dashboard.php"
    : "user/dashboard.php";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bordereaux générés</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen p-8">

<div class="max-w-6xl mx-auto">
    <div class="bg-white p-6 rounded-xl shadow mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Import Excel terminé</h1>
        <p class="text-slate-500 mt-2">
            Les bordereaux de <?= htmlspecialchars($organisme) ?> ont été générés automatiquement.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-100">
                <tr>
                    <th class="p-3 text-left">N° bordereau</th>
                    <th class="p-3 text-left">Organisme</th>
                    <th class="p-3 text-left">Dossiers</th>
                    <th class="p-3 text-left">Montant</th>
                    <th class="p-3 text-left">Statut</th>
                    <th class="p-3 text-left">Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($bordereaux as $b): ?>
                    <tr class="border-t">
                        <td class="p-3 font-bold"><?= htmlspecialchars($b['numero_bordereau']) ?></td>
                        <td class="p-3"><?= htmlspecialchars($b['organisme']) ?></td>
                        <td class="p-3"><?= htmlspecialchars($b['nombre_dossiers']) ?></td>
                        <td class="p-3"><?= number_format((float)$b['montant_total'], 2, ',', ' ') ?> DH</td>
                        <td class="p-3">
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs">
                                Brouillon
                            </span>
                        </td>
                        <td class="p-3">
                            <a href="bordereau_view.php?id=<?= $b['id_bordereau'] ?>"
                               class="bg-blue-600 text-white px-3 py-1 rounded">
                                Consulter
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($bordereaux)): ?>
                    <tr>
                        <td colspan="6" class="p-6 text-center text-slate-500">
                            Aucun bordereau généré.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        <a href="<?= $retourDashboard ?>" class="bg-slate-800 text-white px-5 py-2 rounded-lg">
            Retour dashboard
        </a>
    </div>
</div>

</body>
</html>