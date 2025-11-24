// SAUVEGARDE AUTO TOUTES LES 30 SECONDES
let autoSaveInterval;

function startAutoSave() {
    autoSaveInterval = setInterval(() => {
        saveDraftAutomatic();
    }, 30000); // 30 secondes
}

function saveDraftAutomatic() {
    const formData = {
        fiscal_year: document.getElementById('fiscal_year').value,
        period: document.getElementById('period').value,
        form_data: collectFormData()
    };

    fetch('{{ route("declarations.autoSave") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Affiche un petit indicateur de sauvegarde
            const indicator = document.getElementById('save-indicator') || createSaveIndicator();
            indicator.textContent = '✓ Sauvegardé à ' + new Date().toLocaleTimeString();
            indicator.style.color = '#27ae60';
        }
    })
    .catch(error => console.error('Erreur sauvegarde:', error));
}

// Collecte toutes les données du formulaire
function collectFormData() {
    const data = {};
    document.querySelectorAll('[name^="form_data["]').forEach(input => {
        const key = input.name.replace('form_data[', '').replace(']', '');
        data[key] = input.value;
    });
    return data;
}

// Crée l'indicateur de sauvegarde s'il n'existe pas
function createSaveIndicator() {
    const indicator = document.createElement('div');
    indicator.id = 'save-indicator';
    indicator.className = 'save-indicator';
    indicator.style.position = 'fixed';
    indicator.style.bottom = '10px';
    indicator.style.right = '10px';
    indicator.style.background = '#2c3e50';
    indicator.style.color = 'white';
    indicator.style.padding = '5px 10px';
    indicator.style.borderRadius = '4px';
    indicator.style.fontSize = '0.8rem';
    document.body.appendChild(indicator);
    return indicator;
}

// Démarrer la sauvegarde auto quand la page est chargée
document.addEventListener('DOMContentLoaded', function() {
    startAutoSave();

    // Sauvegarder aussi à chaque changement d'étape
    document.getElementById('nextBtn').addEventListener('click', saveDraftAutomatic);
});
