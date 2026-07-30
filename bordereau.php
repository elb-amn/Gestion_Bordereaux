<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$isAdmin = ($_SESSION['role'] ?? '') === 'admin';

if ($isAdmin && isset($_GET['organisme'])) {
    $organisme = $_GET['organisme'];
} else {
    $organisme = $_SESSION['organisme'] ?? 'CNOPS';
}

$retourDashboard = $isAdmin ? 'admin/dashboard.php' : 'user/dashboard.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Importer Excel - <?= htmlspecialchars($organisme) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen">

<nav class="bg-white border-b px-8 py-4 flex justify-between items-center">
    <div class="flex items-center gap-3">
        <img src="assets/logo.png" class="w-12 h-12 object-contain">
        <div>
            <h1 class="text-xl font-bold text-slate-800">Import Excel</h1>
            <p class="text-slate-500 text-sm">
                Organisme : <?= htmlspecialchars($organisme) ?>
            </p>
        </div>
    </div>

    <a href="<?= $retourDashboard ?>" class="bg-slate-800 text-white px-4 py-2 rounded-lg">
        Retour dashboard
    </a>
</nav>

<main class="max-w-4xl mx-auto p-8">
    <div class="bg-white p-8 rounded-xl shadow">
        <h2 class="text-2xl font-bold text-slate-800 mb-2">
            Générer les bordereaux <?= htmlspecialchars($organisme) ?>
        </h2>

        <p class="text-slate-500 mb-6">
            Importez un fichier Excel. Le système va traiter les factures, calculer les délais,
            trier les dossiers à risque, puis créer automatiquement les bordereaux par groupes de 10.
        </p>

        <?php if ($isAdmin): ?>
            <form method="GET" class="mb-6">
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Choisir l'organisme
                </label>

                <select name="organisme"
                        onchange="this.form.submit()"
                        class="border px-4 py-3 rounded-lg w-full">
                    <option value="CNOPS" <?= $organisme === 'CNOPS' ? 'selected' : '' ?>>CNOPS</option>
                    <option value="CNSS" <?= $organisme === 'CNSS' ? 'selected' : '' ?>>CNSS</option>
                    <option value="AMO TADAMON" <?= $organisme === 'AMO TADAMON' ? 'selected' : '' ?>>AMO TADAMON</option>
                </select>
            </form>
        <?php endif; ?>

        <form action="import_excel.php" method="POST" enctype="multipart/form-data" class="space-y-5">
            <input type="hidden" name="organisme" value="<?= htmlspecialchars($organisme) ?>">

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Fichier Excel
                </label>

                <input type="file"
                       name="excel_file"
                       accept=".xlsx,.xls"
                       required
                       class="w-full border border-slate-300 rounded-lg px-4 py-3 bg-slate-50">
            </div>

            <button type="submit"
                    class="w-full bg-emerald-600 text-white py-4 rounded-lg font-bold hover:bg-emerald-700">
                Importer et générer les bordereaux
            </button>
        </form>
    </div>
</main>

</body>
</html>