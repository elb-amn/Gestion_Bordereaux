<?php
require_once "../includes/auth.php";
requireAdmin();
require_once "../config/database.php";

function formatDateFr($date) {
    if (empty($date)) {
        return "-";
    }

    return date("d/m/Y H:i", strtotime($date));
}

function formatDateSimple($date) {
    if (empty($date)) {
        return "-";
    }

    return date("d/m/Y", strtotime($date));
}

function statutBadge($statut) {
    if ($statut === "enregistre") {
        return '<span class="badge badge-green">Enregistré</span>';
    }

    if ($statut === "envoye") {
        return '<span class="badge badge-blue">Envoyé</span>';
    }

    if ($statut === "accepte") {
        return '<span class="badge badge-emerald">Accepté</span>';
    }

    if ($statut === "rejete") {
        return '<span class="badge badge-red">Rejeté</span>';
    }

    if ($statut === "en_attente") {
        return '<span class="badge badge-orange">En attente</span>';
    }

    return '<span class="badge badge-yellow">Brouillon</span>';
}

$adminName = $_SESSION['prenom'] ?? 'Admin';

$organismes = $pdo->query("
    SELECT *
    FROM organismes
    ORDER BY nom_organisme
")->fetchAll(PDO::FETCH_ASSOC);

$bordereaux = $pdo->query("
    SELECT b.*, u.nom, u.prenom
    FROM bordereaux b
    LEFT JOIN utilisateurs u ON u.id_utilisateur = b.id_utilisateur
    ORDER BY b.date_creation DESC
    LIMIT 12
")->fetchAll(PDO::FETCH_ASSOC);

$imports = $pdo->query("
    SELECT *
    FROM imports_excel
    ORDER BY date_import DESC
    LIMIT 8
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Dashboard BAF</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: #eef3f8;
            color: #172033;
        }

        .app-shell {
            max-width: 1500px;
            margin: 0 auto;
            padding: 28px;
        }

        .topbar {
            background: white;
            border-bottom: 1px solid #dbe4ef;
            padding: 16px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 30;
        }

        .menu-button {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: #1e3a8a;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            border: none;
        }

        .menu-button span {
            width: 22px;
            height: 3px;
            background: white;
            border-radius: 999px;
        }

        .drawer-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 40;
            display: none;
        }

        .drawer-overlay.show {
            display: block;
        }

        .drawer {
            width: 330px;
            max-width: 90%;
            height: 100vh;
            background: #1e3a8a;
            color: white;
            padding: 28px;
            transform: translateX(-100%);
            transition: 0.25s ease;
        }

        .drawer-overlay.show .drawer {
            transform: translateX(0);
        }

        .drawer-link {
            display: block;
            padding: 13px 16px;
            border-radius: 13px;
            color: white;
            font-weight: 700;
            text-decoration: none;
            margin-bottom: 8px;
        }

        .drawer-link:hover,
        .drawer-link.active {
            background: rgba(255, 255, 255, 0.14);
        }

        .hero-card {
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
            color: white;
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 18px 38px rgba(37, 99, 235, 0.20);
            margin-bottom: 24px;
        }

        .section-card {
            background: white;
            border: 1px solid #dbe4ef;
            border-radius: 22px;
            padding: 24px;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
            margin-bottom: 24px;
        }

        .action-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 18px;
            transition: 0.2s ease;
            text-decoration: none;
            color: #172033;
        }

        .action-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 26px rgba(15, 23, 42, 0.10);
            border-color: #bfdbfe;
        }

        .action-icon {
            width: 48px;
            height: 48px;
            border-radius: 15px;
            background: #2563eb;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            flex: none;
        }

        .admin-icon {
            background: #4f46e5;
        }

        .green-icon {
            background: #059669;
        }

        .dark-icon {
            background: #334155;
        }

        .table-wrap {
            overflow-x: auto;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
        }

        .modern-table {
            width: 100%;
            min-width: 1050px;
            border-collapse: collapse;
            font-size: 14px;
        }

        .modern-table thead {
            background: #f1f5f9;
        }

        .modern-table th {
            padding: 14px;
            text-align: left;
            color: #334155;
            font-weight: 900;
            border-bottom: 1px solid #dbe4ef;
        }

        .modern-table td {
            padding: 14px;
            border-bottom: 1px solid #edf2f7;
            vertical-align: middle;
        }

        .modern-table tr:hover {
            background: #f8fafc;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .badge-green { background: #dcfce7; color: #166534; }
        .badge-blue { background: #dbeafe; color: #1d4ed8; }
        .badge-emerald { background: #ccfbf1; color: #0f766e; }
        .badge-red { background: #fee2e2; color: #b91c1c; }
        .badge-orange { background: #ffedd5; color: #c2410c; }
        .badge-yellow { background: #fef3c7; color: #a16207; }

        .btn {
            border-radius: 11px;
            padding: 9px 13px;
            font-weight: 800;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            text-decoration: none;
        }

        .btn-blue { background: #2563eb; color: white; }
        .btn-dark { background: #334155; color: white; }
        .btn-green { background: #059669; color: white; }
        .btn-indigo { background: #4f46e5; color: white; }

        .search-input {
            border: 1px solid #d8e1ec;
            border-radius: 13px;
            padding: 11px 14px;
            outline: none;
            min-width: 260px;
            background: #f8fafc;
        }

        .search-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        @media (max-width: 800px) {
            .app-shell {
                padding: 18px;
            }

            .topbar {
                padding: 14px 18px;
            }
        }
    </style>
</head>

<body>

<header class="topbar">
    <div class="flex items-center gap-4">
        <button class="menu-button" id="openMenu" type="button" aria-label="Ouvrir menu">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <div class="flex items-center gap-3">
            <img src="../assets/logo.png" class="w-12 h-12 bg-white rounded-xl object-contain p-1" alt="Logo">
            <div>
                <h1 class="text-2xl font-black text-slate-900">Administration BAF</h1>
                <p class="text-slate-500">Gestion des bordereaux et des utilisateurs</p>
            </div>
        </div>
    </div>

    <div class="flex items-center gap-4">
        <span class="text-slate-600 font-semibold"><?= htmlspecialchars($adminName) ?></span>
        <a href="../logout.php" class="bg-slate-800 text-white px-5 py-3 rounded-xl hover:bg-slate-900 font-bold">
            Déconnexion
        </a>
    </div>
</header>

<div class="drawer-overlay" id="drawerOverlay">
    <aside class="drawer">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center gap-3">
                <img src="../assets/logo.png" class="w-14 h-14 bg-white rounded-xl object-contain p-1" alt="Logo">
                <div>
                    <h2 class="font-black text-xl">BAF Admin</h2>
                    <p class="text-blue-100 text-sm">Menu principal</p>
                </div>
            </div>

            <button id="closeMenu" class="text-white text-3xl leading-none" type="button">
                ×
            </button>
        </div>

        <nav>
            <a href="dashboard.php" class="drawer-link active">Dashboard</a>
            <a href="users.php" class="drawer-link">Utilisateurs</a>
            <a href="../bordereaux_list.php" class="drawer-link">Liste des bordereaux</a>
            <a href="bordereaux_envoi.php" class="drawer-link">Bordereaux d'envoi</a>
            
            <div class="mt-6 mb-2 text-blue-100 text-xs uppercase tracking-wide font-black">
                Créer bordereau
            </div>

            <?php foreach ($organismes as $org): ?>
                <a href="../bordereau.php?organisme=<?= urlencode($org['nom_organisme']) ?>"
                   class="drawer-link">
                    <?= htmlspecialchars($org['nom_organisme']) ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </aside>
</div>

<main class="app-shell">

    <section class="hero-card">
        <p class="uppercase tracking-wide text-blue-100 text-sm font-black">Espace administrateur</p>
        <h2 class="text-4xl font-black mt-2">Tableau de bord</h2>
        <p class="text-blue-50 mt-2">
            Accès rapide aux bordereaux, aux utilisateurs et aux imports Excel.
        </p>
    </section>

    <section class="section-card">
        <div class="flex flex-wrap justify-between items-end gap-4 mb-5">
            <div>
                <h3 class="text-2xl font-black">Bordereaux par organisme</h3>
                <p class="text-slate-500 mt-1">Créer rapidement un nouveau bordereau selon l'organisme.</p>
            </div>

            <a href="../bordereaux_list.php" class="btn btn-green">
                Voir tous les bordereaux
            </a>
        </div>

        <div class="grid md:grid-cols-3 gap-4">
            <?php foreach ($organismes as $org): ?>
                <a href="../bordereau.php?organisme=<?= urlencode($org['nom_organisme']) ?>"
                   class="action-card">
                    <div>
                        <p class="text-sm text-slate-500 font-semibold">Nouveau bordereau</p>
                        <h4 class="text-xl font-black">
                            <?= htmlspecialchars($org['nom_organisme']) ?>
                        </h4>
                    </div>
                    <div class="action-icon">
                        +
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section-card">
        <div class="flex flex-wrap justify-between items-end gap-4 mb-5">
            <div>
                <h3 class="text-2xl font-black">Actions administrateur</h3>
                <p class="text-slate-500 mt-1">Gestion principale de l'application.</p>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-4">
            <a href="users.php" class="action-card">
                <div>
                    <p class="text-sm text-slate-500 font-semibold">Comptes et rôles</p>
                    <h4 class="text-xl font-black">Gérer utilisateurs</h4>
                </div>
                <div class="action-icon admin-icon">
                    U
                </div>
            </a>

            <a href="../bordereaux_list.php" class="action-card">
                <div>
                    <p class="text-sm text-slate-500 font-semibold">Suivi global</p>
                    <h4 class="text-xl font-black">Liste bordereaux</h4>
                </div>
                <div class="action-icon green-icon">
                    B
                </div>
            </a>
    

            
        </div>
    </section>

    <section class="section-card">
        <div class="flex flex-wrap justify-between items-end gap-4 mb-5">
            <div>
                <h3 class="text-2xl font-black">Derniers bordereaux</h3>
                <p class="text-slate-500 mt-1">Les bordereaux les plus récents avec actions rapides.</p>
            </div>

            <input id="searchBordereau" class="search-input" placeholder="Rechercher bordereau, organisme...">
        </div>

        <div class="table-wrap">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>N° Bordereau</th>
                        <th>Organisme</th>
                        <th>Création</th>
                        <th>Utilisateur</th>
                        <th>Dossiers</th>
                        <th>Montant</th>
                        <th>Statut</th>
                        <th>Actions admin</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($bordereaux)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-slate-500 py-8">
                                Aucun bordereau généré pour le moment.
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($bordereaux as $b): ?>
                        <tr class="bordereau-row">
                            <td class="font-black text-slate-900">
                                <?= htmlspecialchars($b['numero_bordereau']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($b['organisme']) ?>
                            </td>

                            <td>
                                <?= formatDateFr($b['date_creation']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(trim(($b['prenom'] ?? '') . ' ' . ($b['nom'] ?? '')) ?: '-') ?>
                            </td>

                            <td class="font-bold">
                                <?= htmlspecialchars($b['nombre_dossiers']) ?>
                            </td>

                            <td class="font-bold">
                                <?= number_format((float)$b['montant_total'], 2, ',', ' ') ?> DH
                            </td>

                            <td>
                                <?= statutBadge($b['statut']) ?>
                            </td>

                            <td>
                                <div class="flex flex-wrap gap-2">
                                    <a href="../bordereau_view.php?id=<?= $b['id_bordereau'] ?>"
                                       class="btn btn-blue">
                                        Consulter
                                    </a>

                                    <a href="../bordereau_view.php?id=<?= $b['id_bordereau'] ?>&print=1"
                                       class="btn btn-dark">
                                        PDF
                                    </a>

                                    <a href="../bordereaux_list.php"
                                       class="btn btn-indigo">
                                        Suivi
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="section-card">
        <div class="flex flex-wrap justify-between items-end gap-4 mb-5">
            <div>
                <h3 class="text-2xl font-black">Derniers imports Excel</h3>
                <p class="text-slate-500 mt-1">Historique rapide des fichiers importés.</p>
            </div>

            <input id="searchImport" class="search-input" placeholder="Rechercher fichier...">
        </div>

        <div class="table-wrap">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>Fichier</th>
                        <th>Date</th>
                        <th>Patients</th>
                        <th>Organisme</th>
                        <th>Statut</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($imports)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-slate-500 py-8">
                                Aucun import Excel pour le moment.
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($imports as $import): ?>
                        <tr class="import-row">
                            <td class="font-bold"><?= htmlspecialchars($import['nom_fichier']) ?></td>
                            <td><?= formatDateFr($import['date_import']) ?></td>
                            <td><?= htmlspecialchars($import['nombre_patients']) ?></td>
                            <td><?= htmlspecialchars($import['organisme']) ?></td>
                            <td>
                                <?php if ($import['statut'] === 'success'): ?>
                                    <span class="badge badge-green">Succès</span>
                                <?php else: ?>
                                    <span class="badge badge-red">Erreur</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

</main>

<script>
const drawerOverlay = document.getElementById('drawerOverlay');
const openMenu = document.getElementById('openMenu');
const closeMenu = document.getElementById('closeMenu');

openMenu.addEventListener('click', function () {
    drawerOverlay.classList.add('show');
});

closeMenu.addEventListener('click', function () {
    drawerOverlay.classList.remove('show');
});

drawerOverlay.addEventListener('click', function (event) {
    if (event.target === drawerOverlay) {
        drawerOverlay.classList.remove('show');
    }
});

document.getElementById('searchImport').addEventListener('input', function () {
    const value = this.value.toLowerCase();

    document.querySelectorAll('.import-row').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(value) ? '' : 'none';
    });
});

document.getElementById('searchBordereau').addEventListener('input', function () {
    const value = this.value.toLowerCase();

    document.querySelectorAll('.bordereau-row').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(value) ? '' : 'none';
    });
});
</script>

</body>
</html>