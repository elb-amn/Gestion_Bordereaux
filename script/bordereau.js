document.querySelectorAll('.reference-facture').forEach(input => {
    input.addEventListener('blur', async function () {
        const referenceFacture = this.value.trim();
        const row = this.closest('tr');

        if (referenceFacture === '') return;

        const organismeInput = document.getElementById('organisme-bordereau');
        const organisme = organismeInput ? organismeInput.value : '';

        try {
            const response = await fetch(
                'api/get_patient.php?reference_facture=' + encodeURIComponent(referenceFacture) +
                '&organisme=' + encodeURIComponent(organisme)
            );

            const data = await response.json();

            if (data.success) {
                const p = data.patient;

                row.querySelector('.adherents').value = p.adherents || '';
                row.querySelector('.beneficiaires').value = p.beneficiaires || '';
                row.querySelector('.affiliations').value = p.affiliations || '';
                row.querySelector('.immat').value = p.immat || '';
                row.querySelector('.date-entree').value = p.date_entree || '';
                row.querySelector('.date-sortie').value = p.date_sortie || '';
                row.querySelector('.service-entree').value = p.service_entree || '';
                row.querySelector('.service-sortie').value = p.service_sortie || '';
                row.querySelector('.montant-total').value = p.montant_total || '0.00';
                row.querySelector('.montant-organisme').value = p.montant_organisme || '0.00';
                row.querySelector('.part-adherent').value = p.part_adherent || '0.00';

                appliquerDelaiCnops(row, p.date_entree);
                calculerTotaux();
            } else {
                alert(data.message || 'Facture introuvable.');
            }
        } catch (error) {
            alert('Erreur lors de la recherche de la facture.');
        }
    });
});

function appliquerDelaiCnops(row, dateEntree) {
    if (!dateEntree) return;

    const entree = new Date(dateEntree);
    const today = new Date();
    const jours = Math.floor((today - entree) / (1000 * 60 * 60 * 24));

    row.classList.remove('retard-jaune', 'retard-rouge');

    if (jours > 65) {
        row.classList.add('retard-rouge');
    } else if (jours > 45) {
        row.classList.add('retard-jaune');
    }
}

function calculerTotaux() {
    let total = 0;
    let organisme = 0;
    let adherent = 0;

    document.querySelectorAll('.montant-total').forEach(input => total += parseFloat(input.value) || 0);
    document.querySelectorAll('.montant-organisme').forEach(input => organisme += parseFloat(input.value) || 0);
    document.querySelectorAll('.part-adherent').forEach(input => adherent += parseFloat(input.value) || 0);

    document.getElementById('total-general').textContent = total.toFixed(2);
    document.getElementById('total-organisme').textContent = organisme.toFixed(2);
    document.getElementById('total-adherent').textContent = adherent.toFixed(2);
    document.getElementById('total-text').textContent = montantEnLettres(total);
}

function montantEnLettres(montant) {
    const entier = Math.floor(montant);
    const centimes = Math.round((montant - entier) * 100);

    let texte = nombreEnLettres(entier) + ' dirhams';

    if (centimes > 0) {
        texte += ' et ' + nombreEnLettres(centimes) + ' centimes';
    }

    return texte;
}

function nombreEnLettres(n) {
    const unites = [
        'zéro', 'un', 'deux', 'trois', 'quatre', 'cinq', 'six', 'sept', 'huit', 'neuf',
        'dix', 'onze', 'douze', 'treize', 'quatorze', 'quinze', 'seize'
    ];

    const dizaines = ['', '', 'vingt', 'trente', 'quarante', 'cinquante', 'soixante'];

    if (n < 17) return unites[n];
    if (n < 20) return 'dix-' + unites[n - 10];
    if (n < 70) {
        const d = Math.floor(n / 10);
        const r = n % 10;
        return dizaines[d] + (r ? '-' + unites[r] : '');
    }
    if (n < 80) return 'soixante-' + nombreEnLettres(n - 60);
    if (n < 100) return 'quatre-vingt' + (n > 80 ? '-' + nombreEnLettres(n - 80) : '');
    if (n < 1000) {
        const c = Math.floor(n / 100);
        const r = n % 100;
        return (c === 1 ? 'cent' : unites[c] + ' cent') + (r ? ' ' + nombreEnLettres(r) : '');
    }
    if (n < 1000000) {
        const m = Math.floor(n / 1000);
        const r = n % 1000;
        return (m === 1 ? 'mille' : nombreEnLettres(m) + ' mille') + (r ? ' ' + nombreEnLettres(r) : '');
    }

    return n.toString();
}

function afficherModalImport() {
    const params = new URLSearchParams(window.location.search);

    if (params.get('import') !== 'success') return;

    const patients = params.get('patients') || '0';
    const errors = params.get('errors') || '0';
    const montant = params.get('montant') || '0';
    const organisme = params.get('organisme') || '';

    const modal = document.getElementById('importModal');
    const text = document.getElementById('importModalText');

    text.textContent = `Patients importés : ${patients} | Erreurs : ${errors} | Montant : ${montant} DH | Organisme : ${organisme}`;
    modal.classList.add('show');

    setTimeout(() => {
        modal.classList.remove('show');
        window.history.replaceState({}, document.title, window.location.pathname + '?organisme=' + encodeURIComponent(organisme));
    }, 3000);
}

function exporterCSV() {
    let csv = [];

    document.querySelectorAll('.main-table tr').forEach(row => {
        let cols = [];

        row.querySelectorAll('th, td').forEach(cell => {
            const input = cell.querySelector('input');
            cols.push(input ? input.value : cell.innerText.trim());
        });

        csv.push(cols.join(';'));
    });

    const blob = new Blob([csv.join('\n')], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'bordereau.csv';
    link.click();
}

afficherModalImport();