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
                @if (session('success'))
                    <div class="alert alert-success">
                        <span class="alert-icon">✓</span>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <span class="alert-icon">✗</span>
                        <div>
                            <strong>Erreurs de validation :</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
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
                                    <div class="step-label">Bilan</div>
                                    <div class="step-line"></div>
                                </div>
                                <div class="wizard-step" data-step="3">
                                    <div class="step-number">3</div>
                                    <div class="step-label">Résultat</div>
                                    <div class="step-line"></div>
                                </div>
                                <div class="wizard-step" data-step="4">
                                    <div class="step-number">4</div>
                                    <div class="step-label">Fiscal</div>
                                    <div class="step-line"></div>
                                </div>
                                <div class="wizard-step" data-step="5">
                                    <div class="step-number">5</div>
                                    <div class="step-label">TVA</div>
                                    <div class="step-line"></div>
                                </div>
                                <div class="wizard-step" data-step="6">
                                    <div class="step-number">6</div>
                                    <div class="step-label">Versements</div>
                                    <div class="step-line"></div>
                                </div>
                                <div class="wizard-step" data-step="7">
                                    <div class="step-number">7</div>
                                    <div class="step-label">Notes</div>
                                    <div class="step-line"></div>
                                </div>
                                <div class="wizard-step" data-step="8">
                                    <div class="step-number">8</div>
                                    <div class="step-label">Final</div>
                                </div>
                            </div>
                        </div>

                        <div class="wizard-body">
                            <form action="{{ route('declarations.store') }}" method="POST" id="dsfForm">
                                @csrf

                                <!-- ÉTAPE 1 : INFORMATIONS GÉNÉRALES (CORRIGÉE ET COMPLÈTE) -->
                                <div class="form-section active" id="step-1">
                                    <h2 class="section-title">📄 Informations Générales de l'Entreprise</h2>

                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Type de Déclaration *</label>
                                            <select name="form_data[declaration_type]" required class="form-control">
                                                <option value="dsf" selected>DSF SYSCOHADA</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Année Fiscale *</label>
                                            <select name="form_data[fiscal_year]" id="fiscal_year" class="form-control"
                                                required>
                                                @foreach (range(date('Y'), date('Y') - 3) as $year)
                                                    <option value="{{ $year }}"
                                                        {{ old('form_data.fiscal_year', $dsfData->fiscal_year ?? date('Y')) == $year ? 'selected' : '' }}>
                                                        {{ $year }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Dénomination sociale *</label>
                                            <input type="text" name="form_data[denomination]" id="denomination"
                                                value="{{ old('form_data.denomination', $dsfData->denomination ?? '') }}"
                                                placeholder="Nom complet de l'entreprise" required class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Sigle usuel</label>
                                            <input type="text" name="form_data[sigle]" id="sigle"
                                                value="{{ old('form_data.sigle', $dsfData->sigle ?? '') }}"
                                                placeholder="Ex: ENTREPR" class="form-control">
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>N° IFU *</label>
                                            <input type="text" name="form_data[ifu]" id="ifu"
                                                value="{{ old('form_data.ifu', $dsfData->ifu ?? '') }}"
                                                placeholder="0123456789" required class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Date de clôture *</label>
                                            <input type="date" name="form_data[date_cloture]" id="date_cloture"
                                                value="{{ old('form_data.date_cloture', $dsfData->date_cloture ?? now()->format('Y-m-d')) }}"
                                                required class="form-control">
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group" style="flex: 1;">
                                            <label>Adresse complète *</label>
                                            <textarea name="form_data[adresse]" id="adresse" rows="2" required class="form-control"
                                                placeholder="Immeuble, rue, quartier, ville">{{ old('form_data.adresse', $dsfData->adresse ?? '') }}</textarea>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group" style="flex: 1;">
                                            <label>Activité principale *</label>
                                            <input type="text" name="form_data[activite]" id="activite"
                                                value="{{ old('form_data.activite', $dsfData->activite ?? '') }}"
                                                placeholder="Description précise de l'activité" required
                                                class="form-control">
                                        </div>
                                    </div>

                                    <!-- Section repliable pour les informations administratives -->
                                    <div class="section-title" onclick="toggleSection('step1-admin')"
                                        style="cursor: pointer; margin-top: 1.5rem;">
                                        Informations administratives ▼
                                    </div>
                                    <div id="step1-admin" style="display: none;">
                                        <div class="form-row" style="margin-top: 1rem;">
                                            <div class="form-group">
                                                <label>N° Registre du commerce</label>
                                                <input type="text" name="form_data[registre_commerce]"
                                                    id="registre_commerce"
                                                    value="{{ old('form_data.registre_commerce', $dsfData->registre_commerce ?? '') }}"
                                                    class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label>N° Caisse sociale</label>
                                                <input type="text" name="form_data[caisse_sociale]"
                                                    id="caisse_sociale"
                                                    value="{{ old('form_data.caisse_sociale', $dsfData->caisse_sociale ?? '') }}"
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group">
                                                <label>Code activité</label>
                                                <input type="text" name="form_data[code_activite]"
                                                    id="code_activite"
                                                    value="{{ old('form_data.code_activite', $dsfData->code_activite ?? '') }}"
                                                    class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label>N° Téléphone</label>
                                                <input type="tel" name="form_data[telephone]" id="telephone"
                                                    value="{{ old('form_data.telephone', $dsfData->telephone ?? '') }}"
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group" style="flex: 1;">
                                                <label>Email</label>
                                                <input type="email" name="form_data[email]" id="email"
                                                    value="{{ old('form_data.email', $dsfData->email ?? '') }}"
                                                    class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- ÉTAPE 2 : BILAN (ACTIF-PASSIF) -->
                                <div class="form-section" id="step-2">
                                    <h2 class="section-title">📊 Bilan Actif-Passif</h2>
                                    <!-- [Gardez tout le contenu de votre Étape 2 original ici] -->
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Immobilisations (FCFA)</label>
                                            <input type="number" name="form_data[actif_immobilisations_n]"
                                                id="actif_immobilisations_n"
                                                value="{{ old('form_data.actif_immobilisations_n', $dsfData->actif_immobilisations_n ?? 0) }}"
                                                oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Stocks (FCFA)</label>
                                            <input type="number" name="form_data[actif_stocks_n]"
                                                id="actif_stocks_n"
                                                value="{{ old('form_data.actif_stocks_n', $dsfData->actif_stocks_n ?? 0) }}"
                                                oninput="recalculerDSF()" class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Clients et débiteurs (FCFA)</label>
                                            <input type="number" name="form_data[actif_clients_n]"
                                                id="actif_clients_n"
                                                value="{{ old('form_data.actif_clients_n', $dsfData->actif_clients_n ?? 0) }}"
                                                oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Caisse (FCFA)</label>
                                            <input type="number" name="form_data[actif_caisse_n]"
                                                id="actif_caisse_n"
                                                value="{{ old('form_data.actif_caisse_n', $dsfData->actif_caisse_n ?? 0) }}"
                                                oninput="recalculerDSF()" class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Banque (FCFA)</label>
                                            <input type="number" name="form_data[actif_banque_n]"
                                                id="actif_banque_n"
                                                value="{{ old('form_data.actif_banque_n', $dsfData->actif_banque_n ?? 0) }}"
                                                oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label><strong>Total Actif (auto)</strong></label>
                                            <input type="text" id="total_actif_n"
                                                class="form-control calculated-field" readonly
                                                value="{{ old('form_data.total_actif_n', $dsfData->total_actif_n ?? 0) }}">
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Capital (FCFA)</label>
                                            <input type="number" name="form_data[passif_capital]"
                                                id="passif_capital"
                                                value="{{ old('form_data.passif_capital', $dsfData->passif_capital ?? 0) }}"
                                                oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Emprunt (FCFA)</label>
                                            <input type="number" name="form_data[passif_emprunt]"
                                                id="passif_emprunt"
                                                value="{{ old('form_data.passif_emprunt', $dsfData->passif_emprunt ?? 0) }}"
                                                oninput="recalculerDSF()" class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Fournisseurs (FCFA)</label>
                                            <input type="number" name="form_data[passif_fournisseurs]"
                                                id="passif_fournisseurs"
                                                value="{{ old('form_data.passif_fournisseurs', $dsfData->passif_fournisseurs ?? 0) }}"
                                                oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label><strong>Total Passif (auto)</strong></label>
                                            <input type="text" id="total_passif" readonly
                                                class="form-control calculated-field"
                                                value="{{ old('form_data.total_passif', $dsfData->total_passif ?? 0) }}">
                                        </div>
                                    </div>
                                </div>

                                <!-- ÉTAPE 3 À 8 : Gardez votre code existant inchangé -->
                                <!-- [Copiez-collez ici vos étapes 3, 4, 5, 6, 7, 8] -->

                                <!-- Wizard Footer -->
                                <div class="wizard-footer">
                                    <button type="button" class="btn btn-outline" id="prevBtn"
                                        onclick="changeStep(-1)" style="display: none;">
                                        ← Précédent
                                    </button>
                                    <div style="display: flex; gap: 15px;">
                                        <button type="button" class="btn btn-secondary" onclick="saveDraft()">
                                            Enregistrer Brouillon
                                        </button>
                                        <button type="button" class="btn btn-primary" id="nextBtn"
                                            onclick="changeStep(1)">
                                            Suivant →
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        // Configuration du wizard
        let currentStep = 1;
const totalSteps = 8;

function changeStep(direction) {
    if (direction === 1 && currentStep < totalSteps) {
        currentStep++;
    } else if (direction === -1 && currentStep > 1) {
        currentStep--;
    }

    // Mettre à jour l'affichage des étapes
    document.querySelectorAll('.form-section').forEach(section => {
        section.classList.remove('active');
    });
    document.getElementById(`step-${currentStep}`).classList.add('active');

    // Mettre à jour les indicateurs
    document.querySelectorAll('.wizard-step').forEach((step, index) => {
        step.classList.toggle('active', index + 1 === currentStep);
    });

    // Gérer les boutons
    document.getElementById('prevBtn').style.display = currentStep === 1 ? 'none' : 'block';
    document.getElementById('nextBtn').style.display = currentStep === totalSteps ? 'none' : 'block';

    // Scroll vers le haut
    document.querySelector('.wizard-header').scrollIntoView({ behavior: 'smooth' });
}

function toggleSection(sectionId) {
    const section = document.getElementById(sectionId);
    section.style.display = section.style.display === 'none' ? 'block' : 'none';
}
    </script>
    <script src="{{ asset('js/declaration_calcul.js') }}"></script>
    <script src="{{ asset('js/autosave.js') }}"></script>
</body>

</html>
