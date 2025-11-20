<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoDSF - Créer une Déclaration</title>
    @include('admin_style.declarationcreate')
</head>
<body>
    <div class="app-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">🏢 AutoDSF</div>
            </div>
            @include('layouts.nav')
        </aside>

        <main class="main-content">
            <div class="content-area">
                <h1 class="page-title">✏️ Nouvelle Déclaration Fiscale</h1>
                <p class="page-subtitle">Suivez les étapes pour créer votre déclaration DSF</p>

                {{-- Affichage des messages --}}
                @if(session('success'))
                    <div class="alert alert-success">
                        <span class="alert-icon">✓</span>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <span class="alert-icon">✗</span>
                        <div>
                            <strong>Erreurs de validation :</strong>
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form action="{{ route('declarations.store') }}" method="POST" id="declarationForm">
                    @csrf

                    <div class="wizard-container">
                        <div class="wizard-header">
                            <div class="wizard-steps">
                                <div class="wizard-step active" data-step="1">
                                    <div class="step-number">1</div>
                                    <div class="step-label">Informations</div>
                                    <div class="step-line"></div>
                                </div>
                                <div class="wizard-step" data-step="2">
                                    <div class="step-number">2</div>
                                    <div class="step-label">Données</div>
                                    <div class="step-line"></div>
                                </div>
                                <div class="wizard-step" data-step="3">
                                    <div class="step-number">3</div>
                                    <div class="step-label">Audit</div>
                                </div>
                            </div>
                        </div>

                        <div class="wizard-body">
                            <!-- Étape 1: Informations Générales -->
                            <div class="form-section active" id="step-1">
                                <h2 class="section-title">📄 Informations Générales</h2>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="declaration_type">Type de Déclaration *</label>
                                        <select name="declaration_type" id="declaration_type" required>
                                            @foreach($declarationTypes as $value => $label)
                                                <option value="{{ $value }}" {{ old('declaration_type') == $value ? 'selected' : '' }}>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('declaration_type')
                                            <div class="error-message">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="fiscal_year">Année Fiscale *</label>
                                        <select name="fiscal_year" id="fiscal_year" required>
                                            @foreach($years as $year)
                                                <option value="{{ $year }}" {{ old('fiscal_year', $currentYear) == $year ? 'selected' : '' }}>
                                                    {{ $year }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('fiscal_year')
                                            <div class="error-message">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="period">Période *</label>
                                        <select name="period" id="period" required>
                                            @foreach($periods as $period)
                                                <option value="{{ $period }}" {{ old('period') == $period ? 'selected' : '' }}>
                                                    {{ $period }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('period')
                                            <div class="error-message">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="start_date">Date de Début *</label>
                                        <input type="date" name="start_date" id="start_date"
                                               value="{{ old('start_date') }}" required>
                                        @error('start_date')
                                            <div class="error-message">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="end_date">Date de Fin *</label>
                                        <input type="date" name="end_date" id="end_date"
                                               value="{{ old('end_date') }}" required>
                                        @error('end_date')
                                            <div class="error-message">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="notes">Notes (Optionnel)</label>
                                    <textarea name="notes" id="notes" rows="3"
                                              placeholder="Ajouter des notes sur cette déclaration...">{{ old('notes') }}</textarea>
                                    @error('notes')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Étape 2: Données Financières -->
                            <div class="form-section" id="step-2">
                                <h2 class="section-title">💰 Données Financières</h2>

                                <div class="form-group">
                                    <label>Source des Données</label>
                                    <div class="radio-group">
                                        <div class="radio-option">
                                            <input type="radio" id="manual" name="data_source" value="manual" checked>
                                            <label for="manual">Saisie Manuelle</label>
                                        </div>
                                        <div class="radio-option">
                                            <input type="radio" id="genuka" name="data_source" value="genuka">
                                            <label for="genuka">Genuka API</label>
                                        </div>
                                        <div class="radio-option">
                                            <input type="radio" id="excel" name="data_source" value="excel">
                                            <label for="excel">Import Fichier Excel</label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Section pour l'import Excel -->
                                <div id="excel-import-section" style="display: none;">
                                    <div class="form-group">
                                        <label for="excel_file">Fichier Excel</label>
                                        <input type="file" name="excel_file" id="excel_file" accept=".xlsx,.xls,.csv">
                                        <small>Formats acceptés : XLSX, XLS, CSV (max 10MB)</small>
                                    </div>
                                </div>

                                <!-- Section pour la saisie manuelle -->
                                <div id="manual-input-section">
                                    <div class="form-group">
                                        <label for="total_revenue">Total Recettes (FCFA)</label>
                                        <input type="number" name="total_revenue" id="total_revenue"
                                               value="{{ old('total_revenue') }}" step="0.01">
                                    </div>

                                    <div class="form-group">
                                        <label for="total_expenses">Total Dépenses (FCFA)</label>
                                        <input type="number" name="total_expenses" id="total_expenses"
                                               value="{{ old('total_expenses') }}" step="0.01">
                                    </div>

                                    <div class="form-group">
                                        <label for="tax_amount">Montant de la Taxe (FCFA)</label>
                                        <input type="number" name="tax_amount" id="tax_amount"
                                               value="{{ old('tax_amount') }}" step="0.01" readonly>
                                    </div>
                                </div>

                                <button type="button" class="btn btn-secondary" id="syncBtn" style="display: none;">
                                    <span>🔄</span>
                                    <span>Synchroniser avec Genuka</span>
                                </button>
                            </div>

                            <!-- Étape 3: Audit -->
                            <div class="form-section" id="step-3">
                                <h2 class="section-title">🔍 Audit Automatique</h2>

                                <div class="alert alert-info">
                                    <span class="alert-icon">ℹ️</span>
                                    <div>
                                        <strong>L'audit sera effectué automatiquement</strong><br>
                                        <small>Après création, vous pourrez lancer l'analyse intelligente des données.</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="wizard-footer">
                            <button type="button" class="btn btn-outline" id="prevBtn" style="display: none;">← Précédent</button>
                            <div style="display: flex; gap: 15px;">
                                <button type="button" class="btn btn-secondary" onclick="saveDraft()">Enregistrer Brouillon</button>
                                <button type="submit" class="btn btn-primary" id="nextBtn">Suivant →</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        // Gestion du wizard
        let currentStep = 1;
        const totalSteps = 3;

        function updateWizardDisplay() {
            // Masquer toutes les sections
            document.querySelectorAll('.form-section').forEach(section => {
                section.classList.remove('active');
            });

            // Afficher la section courante
            document.getElementById(`step-${currentStep}`).classList.add('active');

            // Mettre à jour les boutons
            document.getElementById('prevBtn').style.display = currentStep === 1 ? 'none' : 'block';

            const nextBtn = document.getElementById('nextBtn');
            if (currentStep === totalSteps) {
                nextBtn.textContent = 'Créer la Déclaration →';
                nextBtn.type = 'submit';
            } else {
                nextBtn.textContent = 'Suivant →';
                nextBtn.type = 'button';
            }

            // Mettre à jour les étapes
            document.querySelectorAll('.wizard-step').forEach((step, index) => {
                if (index + 1 <= currentStep) {
                    step.classList.add('active');
                } else {
                    step.classList.remove('active');
                }
            });
        }

        // Bouton Suivant
        document.getElementById('nextBtn').addEventListener('click', function() {
            if (currentStep < totalSteps) {
                currentStep++;
                updateWizardDisplay();
            }
        });

        // Bouton Précédent
        document.getElementById('prevBtn').addEventListener('click', function() {
            if (currentStep > 1) {
                currentStep--;
                updateWizardDisplay();
            }
        });

        // Gestion de la source de données
        document.querySelectorAll('input[name="data_source"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const excelSection = document.getElementById('excel-import-section');
                const manualSection = document.getElementById('manual-input-section');
                const syncBtn = document.getElementById('syncBtn');

                switch(this.value) {
                    case 'excel':
                        excelSection.style.display = 'block';
                        manualSection.style.display = 'none';
                        syncBtn.style.display = 'none';
                        break;
                    case 'genuka':
                        excelSection.style.display = 'none';
                        manualSection.style.display = 'none';
                        syncBtn.style.display = 'block';
                        break;
                    default:
                        excelSection.style.display = 'none';
                        manualSection.style.display = 'block';
                        syncBtn.style.display = 'none';
                }
            });
        });

        // Calcul automatique de la taxe (exemple avec 5%)
        document.getElementById('total_revenue')?.addEventListener('input', calculateTax);
        document.getElementById('total_expenses')?.addEventListener('input', calculateTax);

        function calculateTax() {
            const revenue = parseFloat(document.getElementById('total_revenue').value) || 0;
            const expenses = parseFloat(document.getElementById('total_expenses').value) || 0;
            const taxableIncome = revenue - expenses;

            // Taux selon le type de déclaration (simplifié)
            const declarationType = document.getElementById('declaration_type').value;
            let taxRate = 0.05; // 5% par défaut

            if (declarationType === 'is') taxRate = 0.30; // 30% pour IS
            if (declarationType === 'tva') taxRate = 0.1925; // 19.25% pour TVA

            const taxAmount = Math.max(0, taxableIncome * taxRate);
            document.getElementById('tax_amount').value = taxAmount.toFixed(2);
        }

        // Sauvegarde en brouillon
        function saveDraft() {
            // Ajouter un champ caché pour indiquer que c'est un brouillon
            const form = document.getElementById('declarationForm');
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'save_draft';
            input.value = '1';
            form.appendChild(input);
            form.submit();
        }

        // Initialisation
        updateWizardDisplay();
    </script>
</body>
</html>
