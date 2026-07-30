<?php
require_once "../includes/auth.php";
requireAdmin();
require_once "../config/database.php";

function formatDateFr($date) {
    if (empty($date)) {
        return "";
    }

    return date("d/m/Y", strtotime($date));
}

$today = date("Y-m-d");
$monday = date("Y-m-d", strtotime("monday this week"));
$sunday = date("Y-m-d", strtotime("sunday this week"));

$dateDebut = $_GET['date_debut'] ?? $monday;
$dateFin = $_GET['date_fin'] ?? $sunday;
$dateDocument = $_GET['date_document'] ?? $today;

$organismes = $pdo->query("
    SELECT nom_organisme
    FROM organismes
    ORDER BY nom_organisme
")->fetchAll(PDO::FETCH_COLUMN);

if (empty($organismes)) {
    $organismes = ['CNOPS', 'CNSS', 'AMO TADAMON'];
}

$stmt = $pdo->prepare("
    SELECT organisme, COUNT(*) AS total
    FROM bordereaux
    WHERE DATE(date_creation) BETWEEN :date_debut AND :date_fin
    GROUP BY organisme
");

$stmt->execute([
    ":date_debut" => $dateDebut,
    ":date_fin" => $dateFin
]);

$resultats = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

$totalGeneral = 0;
foreach ($organismes as $org) {
    $totalGeneral += (int)($resultats[$org] ?? 0);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bordereau d'envoi hebdomadaire</title>
    <style>
        body {
            margin: 0;
            background: #eef3f8;
            font-family: "Times New Roman", serif;
            color: #111827;
        }

        .actions {
            max-width: 1100px;
            margin: 20px auto;
            background: white;
            padding: 16px;
            border-radius: 10px;
            display: flex;
            gap: 12px;
            align-items: end;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.10);
        }

        .actions label {
            font-family: Arial, sans-serif;
            font-size: 13px;
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        .actions input {
            padding: 9px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
        }

        .btn {
            border: none;
            border-radius: 8px;
            padding: 10px 16px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            font-family: Arial, sans-serif;
        }

        .btn-blue {
            background: #2563eb;
            color: white;
        }

        .btn-dark {
            background: #1e293b;
            color: white;
        }

        .document {
            width: 210mm;
            min-height: 297mm;
            margin: 20px auto;
            background: white;
            padding: 18mm 18mm 12mm;
            box-shadow: 0 12px 35px rgba(15, 23, 42, 0.16);
        }

        .header {
            display: grid;
            grid-template-columns: 1fr 110px 1fr;
            align-items: start;
            text-align: center;
            margin-bottom: 18px;
        }

        .header div {
            font-size: 15px;
            line-height: 1.25;
            font-weight: bold;
        }

        .header img {
            width: 95px;
            height: 95px;
            object-fit: contain;
        }

        .arabic {
            direction: rtl;
        }

        .doc-date {
            text-align: right;
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 28px;
        }

        .recipient {
            text-align: center;
            font-size: 17px;
            font-weight: bold;
            line-height: 1.7;
            margin-bottom: 22px;
        }

        .title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 22px;
        }

        .envoi-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            border: 3px double #111827;
        }

        .envoi-table th,
        .envoi-table td {
            border: 3px double #111827;
            vertical-align: top;
        }

        .envoi-table th {
            height: 28px;
            font-size: 17px;
            text-align: center;
            font-weight: bold;
        }

        .designation-cell {
            width: 48%;
            padding: 34px 28px;
            font-size: 18px;
            line-height: 1.35;
        }

        .nombre-cell {
            width: 14%;
            padding: 34px 16px;
            font-size: 18px;
            text-align: center;
        }

        .observation-cell {
            width: 38%;
            padding: 34px 24px;
            font-size: 18px;
            line-height: 1.45;
        }

        .designation-title {
            margin-bottom: 110px;
            text-transform: uppercase;
        }

        .org-list {
            list-style: disc;
            margin-left: 55px;
            padding: 0;
            line-height: 1.45;
        }

        .number-list {
            list-style: none;
            margin-top: 152px;
            padding: 0;
            line-height: 1.45;
        }

        .observation-top {
            margin-top: 70px;
            margin-bottom: 190px;
        }

        .footer {
            text-align: center;
            margin-top: 18px;
            font-size: 15px;
            line-height: 1.25;
        }

        @media print {
            body {
                background: white;
            }

            .actions {
                display: none;
            }

            .document {
                width: auto;
                min-height: auto;
                margin: 0;
                padding: 15mm 16mm 10mm;
                box-shadow: none;
            }

            @page {
                size: A4 portrait;
                margin: 0;
            }
        }
    </style>
</head>

<body>

<form class="actions" method="GET">
    <div>
        <label>Date début</label>
        <input type="date" name="date_debut" value="<?= htmlspecialchars($dateDebut) ?>">
    </div>

    <div>
        <label>Date fin</label>
        <input type="date" name="date_fin" value="<?= htmlspecialchars($dateFin) ?>">
    </div>

    <div>
        <label>Date du document</label>
        <input type="date" name="date_document" value="<?= htmlspecialchars($dateDocument) ?>">
    </div>

    <button type="submit" class="btn btn-blue">Générer</button>
    <button type="button" onclick="window.print()" class="btn btn-dark">Imprimer PDF</button>
    <a href="dashboard.php" class="btn btn-dark">Retour admin</a>
</form>

<main class="document">
    <header class="header">
        <div>
            Royaume du Maroc<br>
            Ministère de la Santé<br>
            Centre Hospitalier Mohammed VI-OUJDA<br>
            Hôpital d'oncologie Hassan II
        </div>

        <div>
            <img src="../assets/logo.png" alt="Logo">
        </div>

        <div class="arabic">
            المملكة المغربية<br>
            وزارة الصحة<br>
            المركز الاستشفائي محمد السادس - وجدة<br>
            مستشفى الأنكولوجيا الحسن الثاني
        </div>
    </header>

    <div class="doc-date">
        Le <?= formatDateFr($dateDocument) ?>
    </div>

    <section class="recipient">
        LE DIRECTEUR DU CENTRE D'ONCOLOGIE HASSAN II OUJDA<br>
        A<br>
        Mr LE SECRETAIRE GENERAL DE CHU
    </section>

    <div class="title">
        BORDEREAU D'ENVOI
    </div>

    <table class="envoi-table">
        <thead>
            <tr>
                <th>Désignations</th>
                <th>Nombre</th>
                <th>Observations</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td class="designation-cell">
                    <div class="designation-title">
                        - BORDEREAUX D'ENVOI<br>
                        (HEBDO) DU <?= formatDateFr($dateDebut) ?> AU <?= formatDateFr($dateFin) ?> <?= date('Y', strtotime($dateFin)) ?><br>
                        DES ORGANISMES SUIVANTS :
                    </div>

                    <ul class="org-list">
                        <?php foreach ($organismes as $org): ?>
                            <li><?= htmlspecialchars($org) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </td>

                <td class="nombre-cell">
                    <ul class="number-list">
                        <?php foreach ($organismes as $org): ?>
                            <?php $nombre = (int)($resultats[$org] ?? 0); ?>
                            <li><?= str_pad($nombre, 2, '0', STR_PAD_LEFT) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </td>

                <td class="observation-cell">
                    <div class="observation-top">
                        Pour toute fin utile.
                    </div>

                    <div>
                        NB : Prière de nous faire retour<br>
                        le présent BRD après accusé de<br>
                        réception.
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <footer class="footer">
        Centre oncologie Hassan II - CHU MOHAMMED VI-Oujda<br>
        Tél : 050 36 53 91 00 - Fax : 05 36 68 71 13 - Site web : www.chuoujda.ma<br>
        Email : centre-oncologie@menara.ma - INPE : 080061716
    </footer>
</main>

</body>
</html>