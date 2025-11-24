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
                    <!-- Champ period requis par autosave/controller; valeur par défaut Q1 -->
                    <input type="hidden" id="period" name="period" value="{{ old('period', 'Q1') }}">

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

                                <!-- ÉTAPE 3 : COMPTE DE RÉSULTAT -->
                                <div class="form-section" id="step-3">
                                    <h2 class="section-title">📈 Compte de Résultat (Produits - Charges)</h2>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Recettes sur ventes ou prestations *</label>
                                            <input type="number" id="cr_ventes" name="form_data[cr_ventes]" value="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Autres recettes</label>
                                            <input type="number" id="cr_autres_recettes" name="form_data[cr_autres_recettes]" value="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Dépenses sur achats *</label>
                                            <input type="number" id="cr_achats" name="form_data[cr_achats]" value="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Dépenses sur loyers</label>
                                            <input type="number" id="cr_loyers" name="form_data[cr_loyers]" value="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Dépenses sur salaires *</label>
                                            <input type="number" id="cr_salaires" name="form_data[cr_salaires]" value="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Dépenses sur impôts et taxes</label>
                                            <input type="number" id="cr_impots" name="form_data[cr_impots]" value="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Dépenses matériels et mobiliers</label>
                                            <input type="number" id="cr_materiels" name="form_data[cr_materiels]" value="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Dépenses matières et fournitures</label>
                                            <input type="number" id="cr_matières" name="form_data[cr_matières]" value="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Autres dépenses</label>
                                            <input type="number" id="cr_autres_charges" name="form_data[cr_autres_charges]" value="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Dotations amortissements</label>
                                            <input type="number" id="cr_dotations" name="form_data[cr_dotations]" value="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                    </div>

                                    <div class="section-title">Résumé Résultat</div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Total Recettes</label>
                                            <input type="text" id="cr_total_recettes" class="form-control calculated-field" readonly value="0">
                                        </div>
                                        <div class="form-group">
                                            <label>Total Charges</label>
                                            <input type="text" id="cr_total_charges" class="form-control calculated-field" readonly value="0">
                                        </div>
                                        <div class="form-group">
                                            <label>Résultat Brut</label>
                                            <input type="text" id="cr_solde" class="form-control calculated-field" readonly value="0">
                                        </div>
                                        <div class="form-group">
                                            <label>RÉSULTAT NET</label>
                                            <input type="text" id="cr_resultat" name="form_data[cr_resultat]" class="form-control calculated-field" readonly value="0">
                                        </div>
                                    </div>
                                </div>

                                <!-- ÉTAPE 4 : CALCULS FISCAUX -->
                                <div class="form-section" id="step-4">
                                    <h2 class="section-title">🧾 Calculs Fiscaux</h2>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Bénéfice fiscal définitif</label>
                                            <input type="text" id="is_benefice_definitif" class="form-control calculated-field" readonly value="0">
                                        </div>
                                        <div class="form-group">
                                            <label>Taux IS (30% par défaut)</label>
                                            <input type="number" id="is_taux" name="form_data[is_taux]" value="30" step="0.1" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>IS brut calculé</label>
                                            <input type="text" id="is_montant_brut" class="form-control calculated-field" readonly value="0">
                                        </div>
                                        <div class="form-group">
                                            <label>Acomptes versés</label>
                                            <input type="number" id="is_acomptes" name="form_data[is_acomptes]" value="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Impôt Net à Payer</label>
                                            <input type="text" id="is_net_a_payer" class="form-control calculated-field" readonly value="0">
                                        </div>
                                        <div class="form-group">
                                            <label>Crédit d'Impôt</label>
                                            <input type="text" id="is_credit_impot" class="form-control calculated-field" readonly value="0">
                                        </div>
                                    </div>
                                </div>

                                <!-- ÉTAPE 5 : TVA & DROITS D'ACCISES -->
                                <div class="form-section" id="step-5">
                                    <h2 class="section-title">🔎 TVA & Droits d'Accises</h2>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Base TVA taux normal (19.25%)</label>
                                            <input type="number" id="tva_base_normale" name="form_data[tva_base_normale]" value="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Base TVA taux zéro (0%)</label>
                                            <input type="number" id="tva_base_zero" name="form_data[tva_base_zero]" value="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>TVA collectée</label>
                                            <input type="text" id="tva_collectee" class="form-control calculated-field" readonly value="0">
                                        </div>
                                        <div class="form-group">
                                            <label>TVA déductible</label>
                                            <input type="number" id="tva_deductible" name="form_data[tva_deductible]" value="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                    </div>

                                    <div class="section-title">Droits d'Accises</div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Produit 1</label>
                                            <input type="text" id="accise_produit_1" name="form_data[accise_produit_1]" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Base taxable 1</label>
                                            <input type="number" id="accise_base_1" name="form_data[accise_base_1]" value="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Taux 1 (%)</label>
                                            <input type="number" id="accise_taux_1" name="form_data[accise_taux_1]" value="0" step="0.01" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Montant 1</label>
                                            <input type="text" id="accise_montant_1" class="form-control calculated-field" readonly value="0">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Produit 2</label>
                                            <input type="text" id="accise_produit_2" name="form_data[accise_produit_2]" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Base taxable 2</label>
                                            <input type="number" id="accise_base_2" name="form_data[accise_base_2]" value="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Taux 2 (%)</label>
                                            <input type="number" id="accise_taux_2" name="form_data[accise_taux_2]" value="0" step="0.01" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Montant 2</label>
                                            <input type="text" id="accise_montant_2" class="form-control calculated-field" readonly value="0">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Produit 3</label>
                                            <input type="text" id="accise_produit_3" name="form_data[accise_produit_3]" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Base taxable 3</label>
                                            <input type="number" id="accise_base_3" name="form_data[accise_base_3]" value="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Taux 3 (%)</label>
                                            <input type="number" id="accise_taux_3" name="form_data[accise_taux_3]" value="0" step="0.01" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Montant 3</label>
                                            <input type="text" id="accise_montant_3" class="form-control calculated-field" readonly value="0">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group" style="flex:1">
                                            <label>Total Droits d'Accises</label>
                                            <input type="text" id="total_accises" class="form-control calculated-field" readonly value="0">
                                        </div>
                                    </div>
                                </div>

                                <!-- ÉTAPE 6 : VERSEMENTS & ACOMPTES -->
                                <div class="form-section" id="step-6">
                                    <h2 class="section-title">💳 Versements & Acomptes</h2>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Précompte sur achats (1%)</label>
                                            <input type="number" id="versement_precompte" name="form_data[versement_precompte]" value="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Acompte IS - Principal</label>
                                            <input type="number" id="versement_acompte_prin" name="form_data[versement_acompte_prin]" value="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Acompte IS - Complémentaire</label>
                                            <input type="number" id="versement_acompte_comp" name="form_data[versement_acompte_comp]" value="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Total Versements</label>
                                            <input type="text" id="total_versements" class="form-control calculated-field" readonly value="0">
                                        </div>
                                    </div>
                                </div>

                                <!-- ÉTAPE 7 : NOTES ANNEXES -->
                                <div class="form-section" id="step-7">
                                    <h2 class="section-title">📝 Notes Annexes</h2>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Matériel, mobilier, cautions (montant total)</label>
                                            <input type="number" id="note1_total" name="form_data[note1_total]" value="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Stocks totaux (Note 2)</label>
                                            <input type="number" id="note2_total" name="form_data[note2_total]" value="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Créances totales (Note 3)</label>
                                            <input type="number" id="note3_creances_total" name="form_data[note3_creances_total]" value="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Dettes totales (Note 3)</label>
                                            <input type="number" id="note3_dettes_total" name="form_data[note3_dettes_total]" value="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                    </div>
                                </div>

                                <!-- ÉTAPE 8 : APERÇU FINAL -->
                                <div class="form-section" id="step-8">
                                    <h2 class="section-title">🔎 Aperçu Final & Export</h2>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Chiffre d'affaires</label>
                                            <input type="text" id="recap_ca" class="form-control calculated-field" readonly value="0">
                                        </div>
                                        <div class="form-group">
                                            <label>Résultat net</label>
                                            <input type="text" id="recap_resultat" class="form-control calculated-field" readonly value="0">
                                        </div>
                                        <div class="form-group">
                                            <label>Impôt dû</label>
                                            <input type="text" id="recap_impot" class="form-control calculated-field" readonly value="0">
                                        </div>
                                        <div class="form-group">
                                            <label>TVA nette</label>
                                            <input type="text" id="recap_tva" class="form-control calculated-field" readonly value="0">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group" style="flex:1">
                                            <label>Commentaires / Observations</label>
                                            <textarea id="commentaires" name="form_data[commentaires]" rows="3" class="form-control"></textarea>
                                        </div>
                                    </div>
                                    <div style="margin-top:1rem">
                                        <button type="button" class="btn btn-primary" onclick="generateFullDSF()">📊 GÉNÉRER LE FICHIER DSF SYSCOHADA</button>
                                    </div>
                                </div>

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
                            <!-- fin wizard-body (le formulaire principal est `#declarationForm`) -->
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

            const target = document.getElementById(`step-${currentStep}`);
            if (target) {
                target.classList.add('active');
            } else {
                console.warn(`Étape ${currentStep} introuvable dans le DOM`);
            }

            // Mettre à jour les indicateurs
            document.querySelectorAll('.wizard-step').forEach((step, index) => {
                step.classList.toggle('active', index + 1 === currentStep);
            });

            // Gérer les boutons (avec garde si absent)
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            if (prevBtn) prevBtn.style.display = currentStep === 1 ? 'none' : 'block';
            if (nextBtn) nextBtn.style.display = currentStep === totalSteps ? 'none' : 'block';

            // Scroll vers le haut (si présent)
            const header = document.querySelector('.wizard-header');
            if (header) header.scrollIntoView({ behavior: 'smooth' });
        }

        function toggleSection(sectionId) {
            const section = document.getElementById(sectionId);
            if (!section) return;
            section.style.display = section.style.display === 'none' ? 'block' : 'none';
        }

        // Initialisation : met à jour l'UI selon l'étape courante
        document.addEventListener('DOMContentLoaded', function () {
            changeStep(0);
        });
    </script>
    <!-- Injecter l'URL et le token CSRF pour les scripts statiques (autosave.js) -->
    <script>
        // window.DSF fournit des constantes JS à partir de Blade (évite d'avoir des doubles-accolades dans des fichiers statiques)
        window.DSF = {
            autoSaveUrl: "{{ route('declarations.autoSave') }}",
            csrfToken: "{{ csrf_token() }}"
        };

        // Avant l'envoi du formulaire, copier certains champs attendus au niveau racine
        // par le contrôleur (declaration_type, fiscal_year, period, start_date, end_date, notes).
        document.getElementById('declarationForm').addEventListener('submit', function (e) {
            // Map des clés attendues -> sources possibles dans form_data[...] ou éléments id
            const mappings = {
                declaration_type: ['form_data[declaration_type]', 'declaration_type'],
                fiscal_year: ['form_data[fiscal_year]', 'fiscal_year'],
                period: ['period'],
                start_date: ['form_data[start_date]','date_debut','start_date'],
                end_date: ['form_data[date_cloture]','date_cloture','end_date'],
                notes: ['form_data[commentaires]','commentaires','notes']
            };

            Object.keys(mappings).forEach(key => {
                let value = '';
                for (const sel of mappings[key]) {
                    // chercher d'abord un champ name="form_data[...]"
                    if (sel.startsWith('form_data[')) {
                        const el = document.querySelector(`[name="${sel}"]`);
                        if (el) { value = el.value; break; }
                    } else {
                        const el = document.getElementById(sel);
                        if (el) { value = el.value || el.textContent || ''; break; }
                    }
                }

                // créer ou mettre à jour un input hidden de niveau racine
                let hidden = this.querySelector(`input[name="${key}"]`);
                if (!hidden) {
                    hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = key;
                    this.appendChild(hidden);
                }
                hidden.value = value;
            });
        });
    </script>

    <script src="{{ asset('js/declaration_calcul.js') }}"></script>
    <script src="{{ asset('js/autosave.js') }}"></script>
</body>

</html>
