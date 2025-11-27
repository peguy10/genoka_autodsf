// Fonction de calcul DSF simplifiée
// Ajout d'un petit helper `setField` pour écrire dans un élément qu'il soit
// un `<input>` (propriété `value`) ou un élément texte (propriété `textContent`).
// function setField(id, value) {
//     const el = document.getElementById(id);
//     if (!el) return; // garde : rien à faire si élément absent
//     try {
//         if ('value' in el) el.value = value;
//         else el.textContent = value;
//     } catch (e) {
//         // Si écriture échoue, loggons pour debug mais ne plantons pas l'app
//         console.warn("Impossible d'écrire sur "+ id + " :", e);
//     }
// }

// function recalculerDSF() {
    
// }

// Appeler au chargement
document.addEventListener('DOMContentLoaded', recalculerDSF);
