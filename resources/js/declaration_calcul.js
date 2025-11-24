// Fonction de calcul DSF simplifiée
// Ajout d'un petit helper `setField` pour écrire dans un élément qu'il soit
// un `<input>` (propriété `value`) ou un élément texte (propriété `textContent`).
function setField(id, value) {
    const el = document.getElementById(id);
    if (!el) return; // garde : rien à faire si élément absent
    try {
        if ('value' in el) el.value = value;
        else el.textContent = value;
    } catch (e) {
        // Si écriture échoue, loggons pour debug mais ne plantons pas l'app
        console.warn(`Impossible d'écrire sur "+id+" :`, e);
    }
}

function recalculerDSF() {
    try {
        // Bilans - Total Actif (exercice N)
        const actif_n = (
            parseFloat(document.getElementById('actif_immobilisations_n')?.value || 0) +
            parseFloat(document.getElementById('actif_stocks_n')?.value || 0) +
            parseFloat(document.getElementById('actif_clients_n')?.value || 0) +
            parseFloat(document.getElementById('actif_caisse_n')?.value || 0) +
            parseFloat(document.getElementById('actif_banque_n')?.value || 0)
        );
        setField('total_actif_n', actif_n.toFixed(2));

        // Bilans - Total Passif
        const passif = (
            parseFloat(document.getElementById('passif_capital')?.value || 0) +
            parseFloat(document.getElementById('passif_emprunt')?.value || 0) +
            parseFloat(document.getElementById('passif_fournisseurs')?.value || 0)
        );
        setField('total_passif', passif.toFixed(2));

        // COMPTE DE RESULTAT
        const ventes = parseFloat(document.getElementById('cr_ventes')?.value || 0);
        const autresRecettes = parseFloat(document.getElementById('cr_autres_recettes')?.value || 0);
        const totalRecettes = ventes + autresRecettes;

        const achats = parseFloat(document.getElementById('cr_achats')?.value || 0);
        const loyers = parseFloat(document.getElementById('cr_loyers')?.value || 0);
        const salaires = parseFloat(document.getElementById('cr_salaires')?.value || 0);
        const impots = parseFloat(document.getElementById('cr_impots')?.value || 0);
        const materiels = parseFloat(document.getElementById('cr_materiels')?.value || 0);
        const matieres = parseFloat(document.getElementById('cr_matières')?.value || 0);
        const autresCharges = parseFloat(document.getElementById('cr_autres_charges')?.value || 0);
        const totalCharges = achats + loyers + salaires + impots + materiels + matieres + autresCharges;

        const dotations = parseFloat(document.getElementById('cr_dotations')?.value || 0);
        const resultat = totalRecettes - totalCharges - dotations;

        setField('cr_resultat', resultat.toFixed(2));

        // CALCULS FISCAUX
        const tauxIS = parseFloat(document.getElementById('is_taux')?.value || 30) / 100;
        const isBrut = Math.max(0, resultat) * tauxIS;
        setField('is_montant_brut', isBrut.toFixed(2));

        const acomptes = parseFloat(document.getElementById('is_acomptes')?.value || 0);
        const netAPayer = Math.max(0, isBrut - acomptes);
        const credit = isBrut - acomptes < 0 ? Math.abs(isBrut - acomptes) : 0;

        setField('is_net_a_payer', netAPayer.toFixed(2));
        setField('is_credit_impot', credit.toFixed(2));

        // TVA
        const baseNormale = parseFloat(document.getElementById('tva_base_normale')?.value || 0);
        const tvaCollectee = baseNormale * 0.1925;
        setField('tva_collectee', tvaCollectee.toFixed(2));

        // APERÇU FINAL - utiliser setField pour écrire quel que soit le type d'élément
        setField('recap_ca', ventes.toLocaleString() + ' FCFA');
        setField('recap_resultat', resultat.toLocaleString() + ' FCFA');
        setField('recap_impot', isBrut.toLocaleString() + ' FCFA');
        // Harmonisation: utiliser `recap_tva` (la vue utilise cet id)
        setField('recap_tva', tvaCollectee.toLocaleString() + ' FCFA');

    } catch (e) {
        console.error('Erreur calcul:', e);
    }
}

// Appeler au chargement
document.addEventListener('DOMContentLoaded', recalculerDSF);
