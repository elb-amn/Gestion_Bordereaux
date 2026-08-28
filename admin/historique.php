<?php
require_once "../includes/auth.php";
requireAdmin();
require_once "../config/database.php";

// Filters
$filterOrg    = trim($_GET['organisme'] ?? '');
$filterType   = trim($_GET['type']      ?? '');
$filterDate   = trim($_GET['date']      ?? '');

$where  = [];
$params = [];

if ($filterOrg) {
    $where[]             = "h.organisme = :organisme";
    $params[':organisme'] = $filterOrg;
}
if ($filterType) {
    $where[]           = "h.type_action = :type_action";
    $params[':type_action'] = $filterType;
}
if ($filterDate) {
    $where[]        = "DATE(h.date_action) = :date_action";
    $params[':date_action'] = $filterDate;
}

$sql = "
    SELECT h.*, b.numero_bordereau
    FROM historique_baf h
    LEFT JOIN bordereaux b ON b.id_bordereau = h.id_bordereau
" . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . "
    ORDER BY h.date_action DESC
    LIMIT 200
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$historique = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Distinct types for filter dropdown
$types = $pdo->query("SELECT DISTINCT type_action FROM historique_baf ORDER BY type_action")->fetchAll(PDO::FETCH_COLUMN);

$adminName = $_SESSION['prenom'] ?? 'Admin';

function timeAgo($datetime) {
    $now  = new DateTime();
    $then = new DateTime($datetime);
    $diff = $now->diff($then);
    if ($diff->days === 0) {
        if ($diff->h === 0) return "Il y a {$diff->i} min";
        return "Il y a {$diff->h}h";
    }
    if ($diff->days === 1) return "Hier";
    if ($diff->days < 7) return "Il y a {$diff->days} jours";
    return $then->format('d/m/Y');
}

function typeConfig($type) {
    $map = [
        'Modification bordereau' => ['bg'=>'#dbeafe','color'=>'#1e40af','dot'=>'#2563eb'],
        'Modification statut'    => ['bg'=>'#dcfce7','color'=>'#166534','dot'=>'#16a34a'],
        'Import Excel'           => ['bg'=>'#fef9c3','color'=>'#713f12','dot'=>'#ca8a04'],
        'Création bordereau'     => ['bg'=>'#f0fdf4','color'=>'#15803d','dot'=>'#22c55e'],
        'Suppression'            => ['bg'=>'#fee2e2','color'=>'#991b1b','dot'=>'#ef4444'],
    ];
    return $map[$type] ?? ['bg'=>'#f1f5f9','color'=>'#334155','dot'=>'#94a3b8'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Historique BAF — Administration</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background:#f1f5f9; font-family:'Segoe UI',sans-serif; color:#1e293b; margin:0; }

        .navbar {
            background:white; border-bottom:1px solid #e2e8f0;
            padding:0 32px; height:60px;
            display:flex; justify-content:space-between; align-items:center;
            position:sticky; top:0; z-index:50;
            box-shadow:0 1px 6px rgba(0,0,0,.06);
        }
        .navbar-brand { font-weight:900; font-size:17px; color:#1e3a8a; display:flex; align-items:center; gap:10px; }
        .nav-links { display:flex; align-items:center; gap:12px; }
        .nav-link { font-size:13px; font-weight:700; color:#64748b; text-decoration:none; padding:6px 12px; border-radius:8px; transition:background .15s; }
        .nav-link:hover { background:#f1f5f9; color:#1e293b; }
        .nav-link.danger { color:#dc2626; }
        .nav-link.danger:hover { background:#fef2f2; }

        .page { max-width:1300px; margin:0 auto; padding:28px 24px; }
        .page-title { font-size:26px; font-weight:900; color:#0f172a; }
        .page-sub   { font-size:14px; color:#64748b; margin-top:4px; margin-bottom:24px; }

        /* Filter bar */
        .filter-bar {
            background:white; border-radius:14px; padding:18px 22px;
            box-shadow:0 2px 12px rgba(0,0,0,.06);
            display:flex; flex-wrap:wrap; gap:12px; align-items:flex-end;
            margin-bottom:22px;
        }
        .filter-group { display:flex; flex-direction:column; gap:4px; }
        .filter-label { font-size:11px; font-weight:800; color:#64748b; text-transform:uppercase; letter-spacing:.05em; }
        .filter-input, .filter-select {
            border:1px solid #e2e8f0; border-radius:8px; padding:7px 12px;
            font-size:13px; font-weight:600; color:#1e293b; background:white;
            outline:none; transition:border .15s;
        }
        .filter-input:focus, .filter-select:focus { border-color:#2563eb; }
        .btn-filter {
            background:#1e3a8a; color:white; border:none; border-radius:8px;
            padding:8px 18px; font-size:13px; font-weight:700; cursor:pointer; transition:background .15s;
        }
        .btn-filter:hover { background:#1d4ed8; }
        .btn-reset {
            background:#f1f5f9; color:#475569; border:1px solid #e2e8f0; border-radius:8px;
            padding:8px 18px; font-size:13px; font-weight:700; cursor:pointer;
            text-decoration:none; display:inline-flex; align-items:center;
        }
        .btn-reset:hover { background:#e2e8f0; }

        /* Timeline card */
        .hist-card {
            background:white; border-radius:14px;
            box-shadow:0 2px 12px rgba(0,0,0,.06); overflow:hidden;
        }
        .hist-header {
            padding:14px 22px; border-bottom:1px solid #f1f5f9;
            display:flex; justify-content:space-between; align-items:center;
        }
        .hist-count { font-size:13px; font-weight:700; color:#64748b; }

        /* Timeline items */
        .timeline { padding:0; list-style:none; margin:0; }
        .tl-item {
            display:flex; gap:16px; padding:16px 22px;
            border-bottom:1px solid #f8fafc; transition:background .12s;
        }
        .tl-item:last-child { border:none; }
        .tl-item:hover { background:#fafbfc; }

        .tl-dot-col { display:flex; flex-direction:column; align-items:center; gap:0; padding-top:2px; }
        .tl-dot { width:12px; height:12px; border-radius:50%; flex-shrink:0; }
        .tl-line { width:2px; background:#f1f5f9; flex:1; margin-top:6px; }

        .tl-body { flex:1; }
        .tl-top { display:flex; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:5px; }
        .tl-badge {
            display:inline-block; font-size:11px; font-weight:800;
            padding:2px 10px; border-radius:999px; text-transform:uppercase; letter-spacing:.05em;
        }
        .tl-desc { font-size:14px; font-weight:600; color:#334155; margin-bottom:4px; }
        .tl-meta { font-size:12px; color:#94a3b8; display:flex; gap:14px; flex-wrap:wrap; }
        .tl-meta span { display:flex; align-items:center; gap:4px; }

        .tl-time { font-size:12px; font-weight:700; color:#94a3b8; white-space:nowrap; text-align:right; min-width:80px; }

        .empty-state { text-align:center; padding:60px 20px; color:#94a3b8; }
        .empty-icon  { font-size:40px; margin-bottom:12px; }
        .empty-text  { font-size:15px; font-weight:700; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="navbar-brand">
        <svg width="20" height="20" fill="none" stroke="#1e3a8a" stroke-width="2" viewBox="0 0 24 24"><path d="M12 8v4l3 3M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Historique BAF
    </div>
    <div class="nav-links">
        <a href="dashboard.php" class="nav-link">← Tableau de bord</a>
        <span style="font-size:13px;font-weight:600;color:#94a3b8"><?= htmlspecialchars($adminName) ?></span>
        <a href="../logout.php" class="nav-link danger">Déconnexion</a>
    </div>
</nav>

<div class="page">
    <div class="page-title">Historique des Actions</div>
    <div class="page-sub">Journal de toutes les modifications effectuées sur les bordereaux.</div>

    <!-- Filter bar -->
    <form method="GET" class="filter-bar">
        <div class="filter-group">
            <label class="filter-label">Organisme</label>
            <select name="organisme" class="filter-select" style="min-width:140px">
                <option value="">Tous</option>
                <?php foreach (['CNOPS','CNSS','AMO TADAMON'] as $o): ?>
                <option value="<?= $o ?>" <?= $filterOrg === $o ? 'selected' : '' ?>><?= $o ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="filter-group">
            <label class="filter-label">Type d'action</label>
            <select name="type" class="filter-select" style="min-width:200px">
                <option value="">Toutes les actions</option>
                <?php foreach ($types as $t): ?>
                <option value="<?= htmlspecialchars($t) ?>" <?= $filterType === $t ? 'selected' : '' ?>><?= htmlspecialchars($t) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="filter-group">
            <label class="filter-label">Date</label>
            <input type="date" name="date" class="filter-input" value="<?= htmlspecialchars($filterDate) ?>">
        </div>
        <button type="submit" class="btn-filter">Filtrer</button>
        <a href="historique.php" class="btn-reset">Réinitialiser</a>
    </form>

    <!-- Timeline -->
    <div class="hist-card">
        <div class="hist-header">
            <div class="font-black text-slate-800">Journal des actions</div>
            <div class="hist-count"><?= count($historique) ?> entrée(s) affichée(s)</div>
        </div>

        <?php if (empty($historique)): ?>
        <div class="empty-state">
            <div class="empty-icon">📋</div>
            <div class="empty-text">Aucune action trouvée pour ces filtres.</div>
        </div>
        <?php else: ?>
        <ul class="timeline">
            <?php foreach ($historique as $i => $h):
                $cfg  = typeConfig($h['type_action']);
                $last = ($i === count($historique) - 1);
            ?>
            <li class="tl-item">
                <div class="tl-dot-col">
                    <div class="tl-dot" style="background:<?= $cfg['dot'] ?>"></div>
                    <?php if (!$last): ?><div class="tl-line"></div><?php endif; ?>
                </div>
                <div class="tl-body">
                    <div class="tl-top">
                        <span class="tl-badge" style="background:<?= $cfg['bg'] ?>;color:<?= $cfg['color'] ?>">
                            <?= htmlspecialchars($h['type_action']) ?>
                        </span>
                        <?php if ($h['organisme']): ?>
                        <span style="font-size:12px;font-weight:700;color:#64748b"><?= htmlspecialchars($h['organisme']) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="tl-desc"><?= htmlspecialchars($h['description']) ?></div>
                    <div class="tl-meta">
                        <span>👤 <?= htmlspecialchars($h['utilisateur'] ?: '—') ?></span>
                        <?php if ($h['numero_bordereau']): ?>
                        <span>
                            📄 <a href="../bordereau_view.php?id=<?= $h['id_bordereau'] ?>"
                                 style="color:#2563eb;font-weight:700;text-decoration:none;"
                                 onmouseover="this.style.textDecoration='underline'"
                                 onmouseout="this.style.textDecoration='none'">
                                <?= htmlspecialchars($h['numero_bordereau']) ?>
                            </a>
                        </span>
                        <?php endif; ?>
                        <span>🕐 <?= date('d/m/Y H:i', strtotime($h['date_action'])) ?></span>
                    </div>
                </div>
                <div class="tl-time"><?= timeAgo($h['date_action']) ?></div>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>
    </div>
</div>

<?php require_once "../includes/ai_copilot_widget.php"; ?>

</body>
</html>
