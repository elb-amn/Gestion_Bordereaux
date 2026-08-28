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

function getOrganismeStyle($nomOrganisme) {
    $nom = strtoupper(trim($nomOrganisme));
    if ($nom === 'CNOPS') {
        return [
            'card_bg' => 'linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%)',
            'badge' => 'CNOPS • Secteur Public',
            'badge_bg' => 'rgba(255, 255, 255, 0.2)',
            'badge_color' => '#ffffff',
            'icon' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h4m-4 0V10m0 0l-2 2m2-2l2 2m-2-2v8"></path></svg>',
            'desc' => 'Génération & Suivi HDJ CNOPS',
            'shadow' => 'rgba(30, 58, 138, 0.28)',
            'icon_bg' => 'rgba(255, 255, 255, 0.18)'
        ];
    }
    if ($nom === 'CNSS') {
        return [
            'card_bg' => 'linear-gradient(135deg, #065f46 0%, #059669 100%)',
            'badge' => 'CNSS • Secteur Privé',
            'badge_bg' => 'rgba(255, 255, 255, 0.2)',
            'badge_color' => '#ffffff',
            'icon' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>',
            'desc' => 'Génération & Suivi AMO CNSS',
            'shadow' => 'rgba(6, 95, 70, 0.28)',
            'icon_bg' => 'rgba(255, 255, 255, 0.18)'
        ];
    }
    if ($nom === 'AMO TADAMON' || $nom === 'AMO') {
        return [
            'card_bg' => 'linear-gradient(135deg, #5b21b6 0%, #7c3aed 100%)',
            'badge' => 'AMO TADAMON • Solidarité',
            'badge_bg' => 'rgba(255, 255, 255, 0.2)',
            'badge_color' => '#ffffff',
            'icon' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>',
            'desc' => 'Génération Régime Tadamon',
            'shadow' => 'rgba(91, 33, 182, 0.28)',
            'icon_bg' => 'rgba(255, 255, 255, 0.18)'
        ];
    }
    return [
        'card_bg' => 'linear-gradient(135deg, #1e293b 0%, #475569 100%)',
        'badge' => htmlspecialchars($nom),
        'badge_bg' => 'rgba(255, 255, 255, 0.2)',
        'badge_color' => '#ffffff',
        'icon' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>',
        'desc' => 'Création Nouveau Bordereau',
        'shadow' => 'rgba(30, 41, 59, 0.28)',
        'icon_bg' => 'rgba(255, 255, 255, 0.18)'
    ];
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

// ── Per-organism analytics data for charts ───────────────────────────────────
$orgStatsList = $pdo->query("
    SELECT
        b.organisme,
        COUNT(b.id_bordereau)                                            AS total_bordereaux,
        COUNT(CASE WHEN b.statut = 'enregistre'  THEN 1 END)            AS nb_enregistre,
        COUNT(CASE WHEN b.statut = 'envoye'      THEN 1 END)            AS nb_envoye,
        COUNT(CASE WHEN b.statut = 'accepte'     THEN 1 END)            AS nb_accepte,
        COUNT(CASE WHEN b.statut = 'rejete'      THEN 1 END)            AS nb_rejete,
        COUNT(CASE WHEN b.statut = 'brouillon'   THEN 1 END)            AS nb_brouillon,
        COUNT(CASE WHEN b.statut = 'en_attente'  THEN 1 END)            AS nb_attente
    FROM bordereaux b
    GROUP BY b.organisme
")->fetchAll(PDO::FETCH_ASSOC);

$orgRiskList = $pdo->query("
    SELECT
        b.organisme,
        COUNT(CASE WHEN bl.statut_delai = 'normal'        THEN 1 END)   AS nb_normal,
        COUNT(CASE WHEN bl.statut_delai = 'alerte_45'     THEN 1 END)   AS nb_alerte,
        COUNT(CASE WHEN bl.statut_delai = 'risque_retard'  THEN 1 END)  AS nb_retard,
        COUNT(CASE WHEN bl.statut_delai = 'risque_rejet'   THEN 1 END)  AS nb_rejet
    FROM bordereau_lignes bl
    INNER JOIN bordereaux b ON bl.id_bordereau = b.id_bordereau
    GROUP BY b.organisme
")->fetchAll(PDO::FETCH_ASSOC);

// Index by organisme name for easy lookup
$orgStats = [];
foreach ($orgStatsList as $row) { $orgStats[$row['organisme']] = $row; }
$orgRisks = [];
foreach ($orgRiskList  as $row) { $orgRisks[$row['organisme']] = $row; }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Dashboard BAF</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
        <div class="flex flex-wrap justify-between items-end gap-4 mb-6">
            <div>
                <h3 class="text-2xl font-black text-slate-900">Bordereaux par organisme</h3>
                <p class="text-slate-500 mt-1 font-medium">Créer rapidement un nouveau bordereau selon l'organisme sélectionné.</p>
            </div>

            <a href="../bordereaux_list.php" class="btn btn-green shadow-md hover:shadow-lg">
                Voir tous les bordereaux
            </a>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <?php foreach ($organismes as $org): ?>
                <?php $theme = getOrganismeStyle($org['nom_organisme']); ?>
                <a href="../bordereau.php?organisme=<?= urlencode($org['nom_organisme']) ?>"
                   class="group relative overflow-hidden rounded-2xl p-6 transition-all duration-300 transform hover:-translate-y-1 hover:shadow-2xl"
                   style="background: <?= $theme['card_bg'] ?>; box-shadow: 0 14px 30px <?= $theme['shadow'] ?>; text-decoration: none;">

                    <!-- Decorative Background Circle -->
                    <div class="absolute -right-6 -bottom-6 w-32 h-32 rounded-full opacity-20 bg-white pointer-events-none group-hover:scale-125 transition-transform duration-500"></div>

                    <div class="flex justify-between items-start mb-6">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black tracking-wide uppercase"
                              style="background: <?= $theme['badge_bg'] ?>; color: <?= $theme['badge_color'] ?>;">
                            <?= $theme['badge'] ?>
                        </span>

                        <div class="w-12 h-12 rounded-xl flex items-center justify-center text-white transition-transform duration-300 group-hover:scale-110"
                             style="background: <?= $theme['icon_bg'] ?>;">
                            <?= $theme['icon'] ?>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-3xl font-black text-white tracking-tight mb-1">
                            <?= htmlspecialchars($org['nom_organisme']) ?>
                        </h4>
                        <p class="text-sm font-semibold opacity-90 text-white">
                            <?= $theme['desc'] ?>
                        </p>
                    </div>

                    <div class="mt-6 pt-4 border-t border-white/20 flex justify-between items-center text-xs font-bold text-white">
                        <span>Créer un bordereau</span>
                        <span class="text-lg transition-transform duration-300 group-hover:translate-x-1">→</span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════════════════
         STATISTIQUES PAR ORGANISME
    ════════════════════════════════════════════════════════════════ -->
    <section class="section-card">
        <div class="mb-6">
            <h3 class="text-2xl font-black text-slate-900">Statistiques par Organisme</h3>
            <p class="text-slate-500 mt-1 font-medium">Analyse comparative des bordereaux et des dossiers à risque pour chaque organisme.</p>
        </div>

        <?php
        $orgDefs = [
            ['key'=>'CNOPS',       'gradient'=>'linear-gradient(135deg,#1e3a8a,#2563eb)', 'accent'=>'#2563eb'],
            ['key'=>'CNSS',        'gradient'=>'linear-gradient(135deg,#065f46,#059669)', 'accent'=>'#059669'],
            ['key'=>'AMO TADAMON', 'gradient'=>'linear-gradient(135deg,#5b21b6,#7c3aed)', 'accent'=>'#7c3aed'],
        ];
        foreach ($orgDefs as $idx => $od):
            $s = $orgStats[$od['key']] ?? ['total_bordereaux'=>0,'nb_enregistre'=>0,'nb_envoye'=>0,'nb_accepte'=>0,'nb_rejete'=>0,'nb_brouillon'=>0,'nb_attente'=>0];
            $r = $orgRisks[$od['key']] ?? ['nb_normal'=>0,'nb_alerte'=>0,'nb_retard'=>0,'nb_rejet'=>0];
            $chartIdStatus = 'status_' . $idx;
            $chartIdRisk   = 'risk_'   . $idx;
        ?>
        <div class="rounded-2xl overflow-hidden border border-slate-100 shadow-sm mb-6">

            <!-- Organism header bar -->
            <div class="px-6 py-4 flex items-center justify-between" style="background:<?= $od['gradient'] ?>">
                <div>
                    <span class="text-white font-black text-xl"><?= htmlspecialchars($od['key']) ?></span>
                    <span class="ml-3 text-white/70 text-sm font-semibold"><?= (int)$s['total_bordereaux'] ?> bordereaux au total</span>
                </div>
                <div class="flex gap-3 text-xs font-bold">
                    <span class="bg-white/20 text-white px-3 py-1 rounded-full"><?= (int)$s['nb_accepte'] ?> Acceptés</span>
                    <span class="bg-white/20 text-white px-3 py-1 rounded-full"><?= (int)$s['nb_rejete'] ?> Rejetés</span>
                </div>
            </div>

            <!-- Stats row -->
            <div class="grid grid-cols-5 divide-x divide-slate-100 bg-white border-b border-slate-100">
                <?php
                $statCells = [
                    ['Enregistrés', $s['nb_enregistre'], '#10b981'],
                    ['Envoyés',     $s['nb_envoye'],     '#3b82f6'],
                    ['Acceptés',    $s['nb_accepte'],    '#14b8a6'],
                    ['Rejetés',     $s['nb_rejete'],     '#ef4444'],
                    ['Brouillons',  $s['nb_brouillon'],  '#f59e0b'],
                ];
                foreach ($statCells as [$label, $val, $clr]):
                ?>
                <div class="py-4 px-5 text-center">
                    <div class="text-2xl font-black" style="color:<?= $clr ?>"><?= (int)$val ?></div>
                    <div class="text-xs font-semibold text-slate-400 mt-1"><?= $label ?></div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Charts row -->
            <div class="grid md:grid-cols-2 gap-0 divide-x divide-slate-100 bg-white">
                <div class="p-6">
                    <div class="text-sm font-black text-slate-700 mb-1">Statuts des Bordereaux</div>
                    <div class="text-xs text-slate-400 mb-4">Répartition par état de traitement</div>
                    <div style="height:200px; position:relative;">
                        <canvas id="<?= $chartIdStatus ?>"></canvas>
                    </div>
                </div>
                <div class="p-6">
                    <div class="text-sm font-black text-slate-700 mb-1">Délais &amp; Risques Dossiers</div>
                    <div class="text-xs text-slate-400 mb-4">Volume de dossiers par niveau de risque</div>
                    <div style="height:200px; position:relative;">
                        <canvas id="<?= $chartIdRisk ?>"></canvas>
                    </div>
                </div>
            </div>

            <!-- Risk risk alert strip (only if risks exist) -->
            <?php if (($r['nb_alerte'] + $r['nb_retard'] + $r['nb_rejet']) > 0): ?>
            <div class="px-6 py-3 bg-red-50 border-t border-red-100 flex flex-wrap gap-4 text-sm font-bold">
                <?php if ($r['nb_alerte'] > 0): ?>
                <span class="text-amber-700">⚠ <?= $r['nb_alerte'] ?> dossiers Alerte 45j</span>
                <?php endif; ?>
                <?php if ($r['nb_retard'] > 0): ?>
                <span class="text-red-600">⚠ <?= $r['nb_retard'] ?> dossiers Risque Retard</span>
                <?php endif; ?>
                <?php if ($r['nb_rejet'] > 0): ?>
                <span class="text-red-900">⚠ <?= $r['nb_rejet'] ?> dossiers Risque Rejet</span>
                <?php endif; ?>
            </div>
            <?php endif; ?>

        </div>

        <script>
        (function() {
            // Status doughnut
            new Chart(document.getElementById('<?= $chartIdStatus ?>'), {
                type: 'doughnut',
                data: {
                    labels: ['Enregistrés','Envoyés','Acceptés','Rejetés','Brouillons','En attente'],
                    datasets:[{
                        data: [<?= (int)$s['nb_enregistre'] ?>,<?= (int)$s['nb_envoye'] ?>,<?= (int)$s['nb_accepte'] ?>,<?= (int)$s['nb_rejete'] ?>,<?= (int)$s['nb_brouillon'] ?>,<?= (int)$s['nb_attente'] ?>],
                        backgroundColor: ['#10b981','#3b82f6','#14b8a6','#ef4444','#f59e0b','#94a3b8'],
                        borderWidth: 2, borderColor:'#ffffff'
                    }]
                },
                options: {
                    responsive:true, maintainAspectRatio:false,
                    plugins:{ legend:{ position:'bottom', labels:{ font:{weight:'bold',size:11}, padding:8 } } }
                }
            });
            // Risk bar
            new Chart(document.getElementById('<?= $chartIdRisk ?>'), {
                type: 'bar',
                data: {
                    labels: ['Normal (<45j)','Alerte 45j','Risque Retard','Risque Rejet'],
                    datasets:[{
                        label:'Dossiers',
                        data: [<?= (int)$r['nb_normal'] ?>,<?= (int)$r['nb_alerte'] ?>,<?= (int)$r['nb_retard'] ?>,<?= (int)$r['nb_rejet'] ?>],
                        backgroundColor:['#10b981','#f59e0b','#ef4444','#7f1d1d'],
                        borderRadius:7
                    }]
                },
                options: {
                    responsive:true, maintainAspectRatio:false,
                    scales:{ y:{ beginAtZero:true, ticks:{ precision:0 } } },
                    plugins:{ legend:{ display:false } }
                }
            });
        })();
        </script>

        <?php endforeach; ?>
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

            <a href="historique.php" class="action-card">
                <div>
                    <p class="text-sm text-slate-500 font-semibold">Journal des actions</p>
                    <h4 class="text-xl font-black">Historique BAF</h4>
                </div>
                <div class="action-icon" style="background:linear-gradient(135deg,#f59e0b,#d97706);color:white;width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:900;">
                    H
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

<?php require_once "../includes/ai_copilot_widget.php"; ?>

</body>
</html>