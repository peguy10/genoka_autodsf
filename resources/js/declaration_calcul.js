// Fonction de calcul DSF simplifiée
function recalculerDSF() {
    try {
        // BILAN - Total Actif
        const actif_n = (
    (parseFloat(document.getElementById('actif_immobilisations_n')?.value || 0)) +
    (parseFloat(document.getElementById('actif_stocks_n')?.value || 0)) +
    (parseFloat(document.getElementById('actif_clients_n')?.value || 0)) +
    (parseFloat(document.getElementById('actif_caisse_n')?.value || 0)) +
    (parseFloat(document.getElementById('actif_banque_n')?.value || 0))
    );
    document.getElementById('total_actif_n').value = actif_n.toFixed(2);

    // BILAN - Total Passif
    const passif = (
    (parseFloat(document.getElementById('passif_capital')?.value || 0)) +
    (parseFloat(document.getElementById('passif_emprunt')?.value || 0)) +
    (parseFloat(document.getElementById('passif_fournisseurs')?.value || 0))
    );
    document.getElementById('total_passif').value = passif.toFixed(2);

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

    document.getElementById('cr_resultat').value = resultat.toFixed(2);

    // CALCULS FISCAUX
    const tauxIS = parseFloat(document.getElementById('is_taux')?.value || 30) / 100;
    const isBrut = Math.max(0, resultat) * tauxIS;
    document.getElementById('is_montant_brut').value = isBrut.toFixed(2);

    const acomptes = parseFloat(document.getElementById('is_acomptes')?.value || 0);
    const netAPayer = Math.max(0, isBrut - acomptes);
    const credit = isBrut - acomptes < 0 ? Math.abs(isBrut - acomptes) : 0;

    document.getElementById('is_net_a_payer').value = netAPayer.toFixed(2);
    document.getElementById('is_credit_impot').value = credit.toFixed(2);

    // TVA
    const baseNormale = parseFloat(document.getElementById('tva_base_normale')?.value || 0);
    const tvaCollectee = baseNormale * 0.1925;
    document.getElementById('tva_collectee').value = tvaCollectee.toFixed(2);

    // APERÇU FINAL
    document.getElementById('recap_ca').textContent = ventes.toLocaleString() + ' FCFA';
    document.getElementById('recap_resultat').textContent = resultat.toLocaleString() + ' FCFA';
    document.getElementById('recap_impot').textContent = isBrut.toLocaleString() + ' FCFA';
    document.getElementById('recap_tva_final').textContent = tvaCollectee.toLocaleString() + ' FCFA';

    } catch (e) {
        console.error('Erreur calcul:', e);
    }
}

// Appeler au chargement
document.addEventListener('DOMContentLoaded', recalculerDSF);
