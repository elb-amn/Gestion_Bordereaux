<?php
$retourDashboard = $retourDashboard ?? "user/dashboard.php";
$bordereau = $bordereau ?? [];
$lignes = $lignes ?? [];
$isAdmin = $isAdmin ?? false;
$isEdit = $isEdit ?? false;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bordereau CNSS <?= $isEdit ? '- Edition' : '' ?></title>
    <link rel="stylesheet" href="style/bordereau.css?v=<?= time() ?>">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div class="topbar">
    <div style="display: flex; gap: 8px; align-items: center;">
        <a href="<?= $retourDashboard ?>" class="btn dark">Retour dashboard</a>

        <?php if ($isAdmin): ?>
            <?php if ($isEdit): ?>
                <a href="bordereau_view.php?id=<?= $bordereau['id_bordereau'] ?>" class="btn gray">Annuler</a>
            <?php else: ?>
                <a href="bordereau_view.php?id=<?= $bordereau['id_bordereau'] ?>&edit=1" class="btn orange">✏️ Modifier Bordereau</a>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <div style="display: flex; gap: 8px; align-items: center;">
        <?php if ($isEdit): ?>
            <button type="submit" form="editBordereauForm" class="btn green">💾 Enregistrer</button>
        <?php else: ?>
            <?php if ($bordereau['statut'] !== 'enregistre'): ?>
                <form action="save_bordereau.php" method="POST">
                    <input type="hidden" name="id_bordereau" value="<?= $bordereau['id_bordereau'] ?>">
                    <button type="submit" class="btn green">Enregistrer</button>
                </form>
            <?php else: ?>
                <span class="badge-success">Bordereau enregistré</span>
            <?php endif; ?>

            <button onclick="window.print()" class="btn blue">Imprimer PDF</button>
        <?php endif; ?>
    </div>
</div>

<?php if ($isEdit): ?>
    <div class="edit-banner">
        <span>✏️</span>
        <span><strong>Mode Édition :</strong> Cliquez sur n'importe quel champ pour modifier les informations du bordereau ou des patients.</span>
    </div>

    <form id="editBordereauForm" action="update_bordereau.php" method="POST">
        <input type="hidden" name="id_bordereau" value="<?= $bordereau['id_bordereau'] ?>">
<?php endif; ?>

<main class="print-page">

    <header class="doc-header">
        <div class="header-text">
            <strong>Royaume du Maroc</strong><br>
            Ministère de la Santé et de la Protection Sociale<br>
            Centre Hospitalier Universitaire Mohammed VI<br>
            Hôpital d'Oncologie Hassan II
        </div>

        <div class="logo-box">
            <img src="assets/logo.png" alt="Logo">
        </div>

        <div class="header-text arabic">
            <strong>المملكة المغربية</strong><br>
            وزارة الصحة والحماية الاجتماعية<br>
            المركز الاستشفائي الجامعي محمد السادس<br>
            مستشفى الأنكولوجيا الحسن الثاني
        </div>
    </header>

    <table class="info-table small-info">
        <tr>
            <th>HOPITAL</th>
            <td>CENTRE D'ONCOLOGIE HASSAN II</td>
        </tr>
        <tr>
            <th>ORGANISME</th>
            <td>
                <?php if ($isEdit): ?>
                    <input type="text" name="organisme" value="<?= htmlspecialchars($bordereau['organisme']) ?>" class="edit-input">
                <?php else: ?>
                    <?= htmlspecialchars($bordereau['organisme']) ?>
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <th>TYPE DE PRESTATION</th>
            <td>
                <?php if ($isEdit): ?>
                    <input type="text" name="type_prestation" value="<?= htmlspecialchars($bordereau['type_prestation']) ?>" class="edit-input">
                <?php else: ?>
                    <?= htmlspecialchars($bordereau['type_prestation']) ?>
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <th>EXERCICE</th>
            <td>
                <?php if ($isEdit): ?>
                    <input type="text" name="exercice" value="<?= htmlspecialchars($bordereau['exercice']) ?>" class="edit-input">
                <?php else: ?>
                    <?= htmlspecialchars($bordereau['exercice']) ?>
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <th>N° BORDEREAU</th>
            <td>
                <?php if ($isEdit): ?>
                    <input type="text" name="numero_bordereau" value="<?= htmlspecialchars($bordereau['numero_bordereau']) ?>" class="edit-input" style="font-weight: 900;" required>
                <?php else: ?>
                    <?= htmlspecialchars($bordereau['numero_bordereau']) ?>
                <?php endif; ?>
            </td>
        </tr>
    </table>

    <table class="main-table cnss-table">
        <thead>
            <tr>
                <th rowspan="2">N° D'ORD</th>
                <th rowspan="2">INDEX PATIENT</th>
                <th colspan="2">NOMS ET PRENOMS</th>
                <th colspan="2">AFFILIATION</th>
                <th rowspan="2">N° PEC</th>
                <th colspan="2">DATES</th>
                <th colspan="2">SERVICES</th>
                <th rowspan="2">REFERENCES DES FACTURES</th>
                <th colspan="3">MONTANTS</th>
            </tr>
            <tr>
                <th>ADHERENTS</th>
                <th>BENEFICIAIRES</th>
                <th>CNSS</th>
                <th>IMMATRICULATIONS</th>
                <th>D'ENTREE</th>
                <th>DE SORTIE</th>
                <th>D'ENTREE</th>
                <th>DE SORTIE</th>
                <th>TOTAL</th>
                <th>PART ORGANISME</th>
                <th>PART PATIENT</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $total = 0;
            $totalOrganisme = 0;
            $totalAdherent = 0;
            ?>

            <?php for ($i = 0; $i < 10; $i++): ?>
                <?php
                $ligne = $lignes[$i] ?? null;

                if ($ligne) {
                    $total += (float)$ligne['montant_total'];
                    $totalOrganisme += (float)$ligne['montant_organisme'];
                    $totalAdherent += (float)$ligne['part_adherent'];
                }

                $class = $ligne ? delaiClass($ligne['statut_delai'] ?? '') : '';
                ?>

                <tr class="<?= $class ?>">
                    <td><?= $i + 1 ?></td>

                    <?php if ($isEdit && $ligne): ?>
                        <td><input type="text" name="patients[<?= $ligne['id_patient'] ?>][index_patient]" value="<?= htmlspecialchars($ligne['index_patient'] ?? '') ?>" class="edit-cell"></td>
                        <td><input type="text" name="patients[<?= $ligne['id_patient'] ?>][adherents]" value="<?= htmlspecialchars($ligne['adherents'] ?? '') ?>" class="edit-cell"></td>
                        <td><input type="text" name="patients[<?= $ligne['id_patient'] ?>][beneficiaires]" value="<?= htmlspecialchars($ligne['beneficiaires'] ?? '') ?>" class="edit-cell"></td>
                        <td><input type="text" name="patients[<?= $ligne['id_patient'] ?>][affiliations]" value="<?= htmlspecialchars($ligne['affiliations'] ?? '') ?>" class="edit-cell"></td>
                        <td><input type="text" name="patients[<?= $ligne['id_patient'] ?>][immat]" value="<?= htmlspecialchars($ligne['immat'] ?? '') ?>" class="edit-cell"></td>
                        <td></td>
                        <td><input type="date" name="patients[<?= $ligne['id_patient'] ?>][date_entree]" value="<?= formatDateSimple($ligne['date_entree'] ?? '') ?>" class="edit-cell"></td>
                        <td><input type="date" name="patients[<?= $ligne['id_patient'] ?>][date_sortie]" value="<?= formatDateSimple($ligne['date_sortie'] ?? '') ?>" class="edit-cell"></td>
                        <td><input type="text" name="patients[<?= $ligne['id_patient'] ?>][service_entree]" value="<?= htmlspecialchars($ligne['service_entree'] ?? '') ?>" class="edit-cell"></td>
                        <td><input type="text" name="patients[<?= $ligne['id_patient'] ?>][service_sortie]" value="<?= htmlspecialchars($ligne['service_sortie'] ?? '') ?>" class="edit-cell"></td>
                        <td><input type="text" name="patients[<?= $ligne['id_patient'] ?>][reference_facture]" value="<?= htmlspecialchars($ligne['reference_facture'] ?? '') ?>" class="edit-cell" style="font-weight:700;"></td>
                        <td><input type="number" step="0.01" name="patients[<?= $ligne['id_patient'] ?>][montant_total]" value="<?= formatMontant($ligne['montant_total']) ?>" class="edit-cell montant-total-input" oninput="recalculerTotaux()"></td>
                        <td><input type="number" step="0.01" name="patients[<?= $ligne['id_patient'] ?>][montant_organisme]" value="<?= formatMontant($ligne['montant_organisme']) ?>" class="edit-cell montant-org-input" oninput="recalculerTotaux()"></td>
                        <td><input type="number" step="0.01" name="patients[<?= $ligne['id_patient'] ?>][part_adherent]" value="<?= formatMontant($ligne['part_adherent']) ?>" class="edit-cell part-adh-input" oninput="recalculerTotaux()"></td>
                    <?php else: ?>
                        <td><?= htmlspecialchars($ligne['index_patient'] ?? '') ?></td>
                        <td><?= htmlspecialchars($ligne['adherents'] ?? '') ?></td>
                        <td><?= htmlspecialchars($ligne['beneficiaires'] ?? '') ?></td>
                        <td><?= htmlspecialchars($ligne['affiliations'] ?? '') ?></td>
                        <td><?= htmlspecialchars($ligne['immat'] ?? '') ?></td>
                        <td></td>
                        <td><?= formatDateSimple($ligne['date_entree'] ?? '') ?></td>
                        <td><?= formatDateSimple($ligne['date_sortie'] ?? '') ?></td>
                        <td><?= htmlspecialchars($ligne['service_entree'] ?? '') ?></td>
                        <td><?= htmlspecialchars($ligne['service_sortie'] ?? '') ?></td>
                        <td><?= htmlspecialchars($ligne['reference_facture'] ?? '') ?></td>
                        <td><?= $ligne ? formatMontant($ligne['montant_total']) : '' ?></td>
                        <td><?= $ligne ? formatMontant($ligne['montant_organisme']) : '' ?></td>
                        <td><?= $ligne ? formatMontant($ligne['part_adherent']) : '' ?></td>
                    <?php endif; ?>
                </tr>
            <?php endfor; ?>

            <tr class="total-row">
                <td colspan="12">TOTAL</td>
                <td><span id="sumTotal"><?= formatMontant($total) ?></span></td>
                <td><span id="sumOrg"><?= formatMontant($totalOrganisme) ?></span></td>
                <td><span id="sumAdh"><?= formatMontant($totalAdherent) ?></span></td>
            </tr>
        </tbody>
    </table>

    <div class="amount-text">
        Arrêté le présent bordereau à la somme de :
        <strong><?= montantEnLettres($total) ?></strong>
    </div>

    <div class="edition-date">
        <?= date('d/m/Y') ?>
    </div>

    <table class="signature-table">
        <tr>
            <th>Unité de Recouvrement</th>
            <th>Bureau d'Admission et de Facturation</th>
            <th>Chef des Affaires Administratives et Economiques</th>
            <th>Directrice</th>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
    </table>

</main>

<?php if ($isEdit): ?>
</form>
<?php endif; ?>

<script>
function recalculerTotaux() {
    let sumTotal = 0;
    let sumOrg = 0;
    let sumAdh = 0;

    document.querySelectorAll('.montant-total-input').forEach(el => {
        sumTotal += parseFloat(el.value) || 0;
    });
    document.querySelectorAll('.montant-org-input').forEach(el => {
        sumOrg += parseFloat(el.value) || 0;
    });
    document.querySelectorAll('.part-adh-input').forEach(el => {
        sumAdh += parseFloat(el.value) || 0;
    });

    const sumTotalEl = document.getElementById('sumTotal');
    const sumOrgEl = document.getElementById('sumOrg');
    const sumAdhEl = document.getElementById('sumAdh');

    if (sumTotalEl) sumTotalEl.textContent = sumTotal.toFixed(2);
    if (sumOrgEl) sumOrgEl.textContent = sumOrg.toFixed(2);
    if (sumAdhEl) sumAdhEl.textContent = sumAdh.toFixed(2);
}
</script>

<?php if (isset($_GET['updated']) && $_GET['updated'] === 'success'): ?>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Mise à jour réussie',
        text: 'Le bordereau a été modifié avec succès.',
        timer: 2000,
        showConfirmButton: false
    });
</script>
<?php endif; ?>

<?php if (isset($_GET['print']) && $_GET['print'] == 1): ?>
<script>
    window.print();
</script>
<?php endif; ?>

</body>
</html>