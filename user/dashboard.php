<?php
require_once "../includes/auth.php";
requireUser();
require_once "../config/database.php";

$userId = $_SESSION['user_id'];
$organisme = $_SESSION['organisme'] ?? 'CNOPS';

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

$stmt = $pdo->prepare("SELECT COUNT(*) FROM patients_cnops WHERE organisme = :organisme");
$stmt->execute([":organisme" => $organisme]);
$patients = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COALESCE(SUM(montant_total), 0) FROM patients_cnops WHERE organisme = :organisme");
$stmt->execute([":organisme" => $organisme]);
$montant = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM bordereaux WHERE organisme = :organisme");
$stmt->execute([":organisme" => $organisme]);
$totalBordereaux = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM bordereaux WHERE organisme = :organisme AND statut = 'enregistre'");
$stmt->execute([":organisme" => $organisme]);
$bordereauxEnregistres = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM bordereaux WHERE organisme = :organisme AND statut = 'envoye'");
$stmt->execute([":organisme" => $organisme]);
$bordereauxEnvoyes = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM bordereaux WHERE organisme = :organisme AND statut = 'accepte'");
$stmt->execute([":organisme" => $organisme]);
$bordereauxAcceptes = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM bordereaux WHERE organisme = :organisme AND statut = 'rejete'");
$stmt->execute([":organisme" => $organisme]);
$bordereauxRejetes = $stmt->fetchColumn();

$stmt = $pdo->prepare("
    SELECT COUNT(*) 
    FROM bordereau_lignes bl
    INNER JOIN bordereaux b ON bl.id_bordereau = b.id_bordereau
    WHERE b.organisme = :organisme AND bl.statut_delai = 'alerte_45'
");
$stmt->execute([":organisme" => $organisme]);
$alerte45 = $stmt->fetchColumn();

$stmt = $pdo->prepare("
    SELECT COUNT(*) 
    FROM bordereau_lignes bl
    INNER JOIN bordereaux b ON bl.id_bordereau = b.id_bordereau
    WHERE b.organisme = :organisme AND bl.statut_delai = 'risque_retard'
");
$stmt->execute([":organisme" => $organisme]);
$risqueRetard = $stmt->fetchColumn();

$stmt = $pdo->prepare("
    SELECT COUNT(*) 
    FROM bordereau_lignes bl
    INNER JOIN bordereaux b ON bl.id_bordereau = b.id_bordereau
    WHERE b.organisme = :organisme AND bl.statut_delai = 'risque_rejet'
");
$stmt->execute([":organisme" => $organisme]);
$risqueRejet = $stmt->fetchColumn();

$stmt = $pdo->prepare("
    SELECT COUNT(*) 
    FROM bordereau_lignes bl
    INNER JOIN bordereaux b ON bl.id_bordereau = b.id_bordereau
    WHERE b.organisme = :organisme AND bl.statut_delai = 'normal'
");
$stmt->execute([":organisme" => $organisme]);
$statutNormal = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM bordereaux WHERE organisme = :organisme AND statut = 'brouillon'");
$stmt->execute([":organisme" => $organisme]);
$bordereauxBrouillon = $stmt->fetchColumn();

$stmt = $pdo->prepare("
    SELECT *
    FROM bordereaux
    WHERE organisme = :organisme
    ORDER BY date_creation DESC
");
$stmt->execute([":organisme" => $organisme]);
$bordereaux = $stmt->fetchAll(PDO::FETCH_ASSOC);


$lienBordereau = "../bordereau.php?organisme=" . urlencode($organisme);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Utilisateur - BAF</title>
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

        .navbar {
            background: white;
            border-bottom: 1px solid #dbe4ef;
            padding: 16px 34px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .institution-card {
            background: white;
            border: 1px solid #dbe4ef;
            border-radius: 18px;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
            padding: 24px 32px;
            margin-bottom: 26px;
            display: grid;
            grid-template-columns: 1fr 150px 1fr;
            align-items: center;
            gap: 24px;
        }

        .institution-text {
            text-align: center;
            line-height: 1.55;
            font-size: 15px;
            color: #24324a;
        }

        .institution-text strong {
            font-size: 18px;
            color: #0f172a;
        }

        .institution-ar {
            direction: rtl;
            font-family: Arial, sans-serif;
        }

        .logo-center {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .logo-center img {
            width: 118px;
            height: 118px;
            object-fit: contain;
            background: #ffffff;
            padding: 12px;
            border-radius: 28px;
            border: 1px solid #e5edf6;
            box-shadow: 0 10px 22px rgba(15, 23, 42, 0.10);
        }

        .hero-card {
            background: linear-gradient(135deg, #0f766e, #2563eb);
            border-radius: 22px;
            color: white;
            padding: 34px;
            margin-bottom: 26px;
            box-shadow: 0 18px 36px rgba(37, 99, 235, 0.22);
        }

        .stat-card {
            background: white;
            border: 1px solid #dbe4ef;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.07);
        }

        .stat-label {
            color: #64748b;
            font-size: 14px;
            font-weight: 600;
        }

        .stat-value {
            font-size: 34px;
            line-height: 1.1;
            font-weight: 900;
            margin-top: 8px;
        }

        .section-card {
            background: white;
            border: 1px solid #dbe4ef;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
        }

        .primary-action {
            display: block;
            width: 100%;
            background: #059669;
            color: white;
            text-align: center;
            font-size: 20px;
            font-weight: 900;
            padding: 18px;
            border-radius: 16px;
            transition: 0.2s ease;
        }

        .primary-action:hover {
            background: #047857;
            transform: translateY(-1px);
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

        .table-wrap {
            overflow-x: auto;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
        }

        .modern-table {
            width: 100%;
            min-width: 1180px;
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
            vertical-align: top;
        }

        .modern-table tr:hover {
            background: #f8fafc;
        }

        .form-control {
            border: 1px solid #d8e1ec;
            border-radius: 10px;
            padding: 9px 11px;
            width: 100%;
            background: white;
            outline: none;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .btn {
            border-radius: 10px;
            padding: 9px 13px;
            font-weight: 800;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            text-decoration: none;
        }

        .btn-blue { background: #2563eb; color: white; }
        .btn-dark { background: #334155; color: white; }
        .btn-indigo { background: #4f46e5; color: white; }
        .btn-light { background: #eef2ff; color: #3730a3; }

        details summary {
            cursor: pointer;
            list-style: none;
        }

        details summary::-webkit-details-marker {
            display: none;
        }

        @media (max-width: 900px) {
            .institution-card {
                grid-template-columns: 1fr;
            }

            .logo-center {
                order: -1;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="flex items-center gap-3">
        <img src="../assets/logo.png" class="w-12 h-12 object-contain" alt="Logo">
        <div>
            <h1 class="text-2xl font-black text-slate-900">Espace Utilisateur BAF</h1>
            <p class="text-slate-500">Organisme : <?= htmlspecialchars($organisme) ?></p>
        </div>
    </div>

    <a href="../logout.php" class="bg-slate-800 text-white px-6 py-3 rounded-xl hover:bg-slate-900 font-bold">
        Déconnexion
    </a>
</nav>

<main class="app-shell">

    <section class="institution-card">
        <div class="institution-text">
            <strong>Royaume du Maroc</strong><br>
            Ministère de la Santé et de la Protection Sociale<br>
            Centre Hospitalier Universitaire Mohammed VI<br>
            Hôpital d'Oncologie Hassan II
        </div>

        <div class="logo-center">
            <img src="../assets/logo.png" alt="Logo CHU">
        </div>

        <div class="institution-text institution-ar">
            <strong>المملكة المغربية</strong><br>
            وزارة الصحة والحماية الاجتماعية<br>
            المركز الاستشفائي الجامعي محمد السادس<br>
            مستشفى الأنكولوجيا الحسن الثاني
        </div>
    </section>

    <section class="hero-card">
        <p class="text-sm uppercase tracking-wide opacity-80 font-bold">Dashboard organisme</p>
        <h2 class="text-5xl font-black mt-2">Tableau de bord <?= htmlspecialchars($organisme) ?></h2>
        <p class="text-lg mt-3 opacity-90">
            Gestion des imports Excel, bordereaux, dates d'envoi et suivi administratif.
        </p>
    </section>

    <?php if (isset($_GET['save']) && $_GET['save'] === 'success'): ?>
        <div class="mb-6 bg-green-100 text-green-700 border border-green-300 p-4 rounded-xl">
            Bordereau enregistré avec succès.
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['date']) && $_GET['date'] === 'updated'): ?>
        <div class="mb-6 bg-blue-100 text-blue-700 border border-blue-300 p-4 rounded-xl">
            Date d'envoi mise à jour avec succès.
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['statut']) && $_GET['statut'] === 'updated'): ?>
        <div class="mb-6 bg-indigo-100 text-indigo-700 border border-indigo-300 p-4 rounded-xl">
            Statut du bordereau mis à jour avec succès.
        </div>
    <?php endif; ?>

    

    <section class="section-card mb-7">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h3 class="text-2xl font-black">Action principale</h3>
                <p class="text-slate-500">Importer un fichier Excel et générer automatiquement les bordereaux.</p>
            </div>
        </div>

        <a href="<?= $lienBordereau ?>" class="primary-action">
            Générer bordereau
        </a>
    </section>

    <section class="grid md:grid-cols-5 gap-5 mb-7">
        <div class="stat-card">
            <p class="stat-label">Bordereaux créés</p>
            <h3 class="stat-value text-slate-900"><?= $totalBordereaux ?></h3>
        </div>

        <div class="stat-card">
            <p class="stat-label">Enregistrés</p>
            <h3 class="stat-value text-green-600"><?= $bordereauxEnregistres ?></h3>
        </div>

        <div class="stat-card">
            <p class="stat-label">Envoyés</p>
            <h3 class="stat-value text-blue-600"><?= $bordereauxEnvoyes ?></h3>
        </div>

        <div class="stat-card">
            <p class="stat-label">Acceptés</p>
            <h3 class="stat-value text-emerald-600"><?= $bordereauxAcceptes ?></h3>
        </div>

        <div class="stat-card">
            <p class="stat-label">Rejetés</p>
            <h3 class="stat-value text-red-600"><?= $bordereauxRejetes ?></h3>
        </div>
    </section>

    <section class="grid md:grid-cols-3 gap-5 mb-7">
        <div class="stat-card">
            <p class="stat-label">Alerte 45 jours</p>
            <h3 class="stat-value text-yellow-600"><?= $alerte45 ?></h3>
        </div>

        <div class="stat-card">
            <p class="stat-label">Risque retard</p>
            <h3 class="stat-value text-red-500"><?= $risqueRetard ?></h3>
        </div>

        <div class="stat-card">
            <p class="stat-label">Risque rejet</p>
            <h3 class="stat-value text-red-800"><?= $risqueRejet ?></h3>
        </div>
    </section>

    <!-- Visual Analytics Graphs Section -->
    <section class="grid md:grid-cols-2 gap-6 mb-7">
        <div class="section-card">
            <h3 class="text-xl font-black text-slate-900 mb-1">📊 Statuts des Bordereaux</h3>
            <p class="text-xs text-slate-500 mb-4">Répartition des bordereaux générés par état de traitement.</p>
            <div style="height: 250px; position: relative;">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <div class="section-card">
            <h3 class="text-xl font-black text-slate-900 mb-1">⚠️ Délais & Risques Dossiers</h3>
            <p class="text-xs text-slate-500 mb-4">Volume total des dossiers par niveau de risque et délai de sortie.</p>
            <div style="height: 250px; position: relative;">
                <canvas id="riskChart"></canvas>
            </div>
        </div>
    </section>

    <section class="section-card">
        <div class="flex flex-wrap gap-4 justify-between items-end mb-5">
            <div>
                <h3 class="text-2xl font-black">Liste des bordereaux <?= htmlspecialchars($organisme) ?></h3>
                <p class="text-slate-500 mt-1">
                    Consultez les bordereaux, ajoutez la date d'envoi et suivez leur statut.
                </p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>N° Bordereau</th>
                        <th>Création</th>
                        <th>Enregistrement</th>
                        <th>Date d'envoi</th>
                        <th>Réponse</th>
                        <th>Dossiers</th>
                        <th>Montant</th>
                        <th>Statut</th>
                        <th>Suivi</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($bordereaux)): ?>
                        <tr>
                            <td colspan="10" class="text-center text-slate-500 py-8">
                                Aucun bordereau généré pour le moment.
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($bordereaux as $b): ?>
                        <tr>
                            <td class="font-black text-slate-900">
                                <?= htmlspecialchars($b['numero_bordereau']) ?>
                            </td>

                            <td>
                                <?= formatDateFr($b['date_creation']) ?>
                            </td>

                            <td>
                                <?= formatDateFr($b['date_enregistrement'] ?? null) ?>
                            </td>

                            <td>
                                <form action="../update_date_envoi.php" method="POST" class="flex gap-2">
                                    <input type="hidden" name="id_bordereau" value="<?= $b['id_bordereau'] ?>">

                                    <input type="date"
                                           name="date_envoi"
                                           value="<?= htmlspecialchars($b['date_envoi'] ?? '') ?>"
                                           class="form-control min-w-[145px]">

                                    <button type="submit" class="btn btn-blue">
                                        OK
                                    </button>
                                </form>
                            </td>

                            <td>
                                <?= formatDateSimple($b['date_reponse'] ?? null) ?>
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

                            <td class="min-w-[260px]">
                                <details>
                                    <summary class="btn btn-light w-full">
                                        Modifier le suivi
                                    </summary>

                                    <form action="../update_statut_bordereau.php" method="POST" class="space-y-2 mt-3">
                                        <input type="hidden" name="id_bordereau" value="<?= $b['id_bordereau'] ?>">

                                        <select name="statut" class="form-control">
                                            <option value="brouillon" <?= $b['statut'] === 'brouillon' ? 'selected' : '' ?>>Brouillon</option>
                                            <option value="enregistre" <?= $b['statut'] === 'enregistre' ? 'selected' : '' ?>>Enregistré</option>
                                            <option value="envoye" <?= $b['statut'] === 'envoye' ? 'selected' : '' ?>>Envoyé</option>
                                            <option value="accepte" <?= $b['statut'] === 'accepte' ? 'selected' : '' ?>>Accepté</option>
                                            <option value="rejete" <?= $b['statut'] === 'rejete' ? 'selected' : '' ?>>Rejeté</option>
                                            <option value="en_attente" <?= $b['statut'] === 'en_attente' ? 'selected' : '' ?>>En attente</option>
                                        </select>

                                        <input type="date"
                                               name="date_reponse"
                                               value="<?= htmlspecialchars($b['date_reponse'] ?? '') ?>"
                                               class="form-control">

                                        <textarea name="motif_rejet"
                                                  placeholder="Motif rejet si nécessaire"
                                                  class="form-control h-20"><?= htmlspecialchars($b['motif_rejet'] ?? '') ?></textarea>

                                        <button type="submit" class="btn btn-indigo w-full">
                                            Mettre à jour
                                        </button>
                                    </form>
                                </details>
                            </td>

                            <td>
                                <div class="flex flex-col gap-2 min-w-[110px]">
                                    <a href="../bordereau_view.php?id=<?= $b['id_bordereau'] ?>" class="btn btn-blue">
                                        Consulter
                                    </a>

                                    <a href="../bordereau_view.php?id=<?= $b['id_bordereau'] ?>&print=1" class="btn btn-dark">
                                        PDF
                                    </a>
                                </div>
                            </td>
                        </tr>

                        <?php if (!empty($b['motif_rejet'])): ?>
                            <tr>
                                <td colspan="10" class="bg-red-50 text-red-700">
                                    <strong>Motif de rejet :</strong>
                                    <?= htmlspecialchars($b['motif_rejet']) ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctxStatus = document.getElementById('statusChart');
    if (ctxStatus) {
        new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: ['Enregistrés', 'Envoyés', 'Acceptés', 'Rejetés', 'Brouillons'],
                datasets: [{
                    data: [
                        <?= (int)$bordereauxEnregistres ?>,
                        <?= (int)$bordereauxEnvoyes ?>,
                        <?= (int)$bordereauxAcceptes ?>,
                        <?= (int)$bordereauxRejetes ?>,
                        <?= (int)$bordereauxBrouillon ?>
                    ],
                    backgroundColor: ['#10b981', '#3b82f6', '#14b8a6', '#ef4444', '#f59e0b'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { font: { weight: 'bold', size: 12 } } }
                }
            }
        });
    }

    const ctxRisk = document.getElementById('riskChart');
    if (ctxRisk) {
        new Chart(ctxRisk, {
            type: 'bar',
            data: {
                labels: ['Normal (<45j)', 'Alerte 45j', 'Risque Retard (60j+)', 'Risque Rejet (90j+)'],
                datasets: [{
                    label: 'Nombre de Dossiers',
                    data: [
                        <?= (int)$statutNormal ?>,
                        <?= (int)$alerte45 ?>,
                        <?= (int)$risqueRetard ?>,
                        <?= (int)$risqueRejet ?>
                    ],
                    backgroundColor: ['#10b981', '#d97706', '#ef4444', '#991b1b'],
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }
});
</script>

</body>
</html>