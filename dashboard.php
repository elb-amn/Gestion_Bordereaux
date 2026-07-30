<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Gestion BAF</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen">

    <nav class="bg-white border-b border-slate-200 px-8 py-4 flex justify-between items-center">
        <div class="flex items-center gap-4">
            <img src="assets/logo.png" alt="Logo" class="w-12 h-12 object-contain">
            <div>
                <h1 class="text-xl font-bold text-slate-800">Gestion BAF</h1>
                <p class="text-sm text-slate-500">Tableau de bord</p>
            </div>
        </div>

        <a href="logout.php" class="bg-slate-800 text-white px-4 py-2 rounded-lg hover:bg-slate-900">
            Déconnexion
        </a>
    </nav>

    <main class="max-w-6xl mx-auto px-6 py-10">
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-slate-800">Bienvenue</h2>
            <p class="text-slate-500 mt-2">Choisissez une opération à effectuer.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl shadow p-6 border border-slate-200">
                <h3 class="text-lg font-bold text-slate-800 mb-2">Bordereau CNOPS</h3>
                <p class="text-slate-500 mb-6">Créer, remplir et imprimer le bordereau.</p>
                <a href="bordereau.php" class="inline-block bg-blue-700 text-white px-5 py-2 rounded-lg hover:bg-blue-800">
                    Ouvrir
                </a>
            </div>

            <div class="bg-white rounded-xl shadow p-6 border border-slate-200">
                <h3 class="text-lg font-bold text-slate-800 mb-2">Import Excel</h3>
                <p class="text-slate-500 mb-6">Importer les patients CNOPS depuis Excel.</p>
                <a href="bordereau.php" class="inline-block bg-emerald-600 text-white px-5 py-2 rounded-lg hover:bg-emerald-700">
                    Importer
                </a>
            </div>

            <div class="bg-white rounded-xl shadow p-6 border border-slate-200">
                <h3 class="text-lg font-bold text-slate-800 mb-2">Patients</h3>
                <p class="text-slate-500 mb-6">Utiliser les données importées automatiquement.</p>
                <a href="bordereau.php" class="inline-block bg-slate-700 text-white px-5 py-2 rounded-lg hover:bg-slate-800">
                    Consulter
                </a>
            </div>
        </div>
    </main>

</body>
</html>