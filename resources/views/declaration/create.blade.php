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
                                                value="{{ old('form_data.actif_immobilisations_n', $dsfData->actif_immobilisations_n ?? '') }}"
                                                placeholder="0"
                                                oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Stocks (FCFA)</label>
                                            <input type="number" name="form_data[actif_stocks_n]"
                                                id="actif_stocks_n"
                                                value="{{ old('form_data.actif_stocks_n', $dsfData->actif_stocks_n ?? '') }}"
                                                placeholder="0"
                                                oninput="recalculerDSF()" class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Clients et débiteurs (FCFA)</label>
                                            <input type="number" name="form_data[actif_clients_n]"
                                                id="actif_clients_n"
                                                value="{{ old('form_data.actif_clients_n', $dsfData->actif_clients_n ?? '') }}"
                                                placeholder="0"
                                                oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Caisse (FCFA)</label>
                                            <input type="number" name="form_data[actif_caisse_n]"
                                                id="actif_caisse_n"
                                                value="{{ old('form_data.actif_caisse_n', $dsfData->actif_caisse_n ?? '') }}"
                                                placeholder="0"
                                                oninput="recalculerDSF()" class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Banque (FCFA)</label>
                                            <input type="number" name="form_data[actif_banque_n]"
                                                id="actif_banque_n"
                                                value="{{ old('form_data.actif_banque_n', $dsfData->actif_banque_n ?? '') }}"
                                                placeholder="0"
                                                oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label><strong>Total Actif (auto)</strong></label>
                                            <input type="text" id="total_actif_n"
                                                class="form-control calculated-field" readonly
                                                value="{{ old('form_data.total_actif_n', $dsfData->total_actif_n ?? 0) }}">
                                        </div>
                                    </div>
                                    </br>
                                    <hr>
                                    </br>
                                    </br>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Capital (FCFA)</label>
                                            <input type="number" name="form_data[passif_capital]"
                                                id="passif_capital"
                                                value="{{ old('form_data.passif_capital', $dsfData->passif_capital ?? '') }}"
                                                placeholder="0"
                                                oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Emprunt (FCFA)</label>
                                            <input type="number" name="form_data[passif_emprunt]"
                                                id="passif_emprunt"
                                                value="{{ old('form_data.passif_emprunt', $dsfData->passif_emprunt ?? '') }}"
                                                placeholder="0"
                                                oninput="recalculerDSF()" class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Fournisseurs (FCFA)</label>
                                            <input type="number" name="form_data[passif_fournisseurs]"
                                                id="passif_fournisseurs"
                                                value="{{ old('form_data.passif_fournisseurs', $dsfData->passif_fournisseurs ?? '') }}"
                                                placeholder="0"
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
                                            <input type="number" id="cr_ventes" name="form_data[cr_ventes]" value="" placeholder="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Autres recettes</label>
                                            <input type="number" id="cr_autres_recettes" name="form_data[cr_autres_recettes]" value="" placeholder="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Dépenses sur achats *</label>
                                            <input type="number" id="cr_achats" name="form_data[cr_achats]" value="" placeholder="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Dépenses sur loyers</label>
                                            <input type="number" id="cr_loyers" name="form_data[cr_loyers]" value="" placeholder="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Dépenses sur salaires *</label>
                                            <input type="number" id="cr_salaires" name="form_data[cr_salaires]" value="" placeholder="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Dépenses sur impôts et taxes</label>
                                            <input type="number" id="cr_impots" name="form_data[cr_impots]" value="" placeholder="0"  oninput="recalculerDSF()" class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Dépenses matériels et mobiliers</label>
                                            <input type="number" id="cr_materiels" name="form_data[cr_materiels]" value="" placeholder="0"  oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Dépenses matières et fournitures</label>
                                            <input type="number" id="cr_matières" name="form_data[cr_matières]" value="" placeholder="0"  oninput="recalculerDSF()" class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Autres dépenses</label>
                                            <input type="number" id="cr_autres_charges" name="form_data[cr_autres_charges]" value="" placeholder="0"  oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Dotations amortissements</label>
                                            <input type="number" id="cr_dotations" name="form_data[cr_dotations]" value="" placeholder="0"  oninput="recalculerDSF()" class="form-control">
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
                                            <input type="number" id="is_benefice_definitif" class="form-control calculated-field" value="" placeholder="0" oninput="recalculerDSF()">
                                        </div>
                                        <div class="form-group">
                                            <label>Taux IS (30% par défaut)</label>
                                            <input type="number" id="is_taux" name="form_data[is_taux]" readonly="True" value="30" step="0.1" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Impôts sur les sociétés</label>
                                            <input type="text" id="is_montant_brut" class="form-control calculated-field" readonly="True" value="0">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>TPRCM non retenue à la source (montant)</label>
                                            <input type="number" id="is_tprcm_non_retn" class="form-control calculated-field" value="" placeholder="0" oninput="recalculerDSF()">
                                        </div>
                                        <div class="form-group">
                                            <label>Taux (15% par défaut)</label>
                                            <input type="number" id="is_taux_tprcm" name="form_data[is_taux_tprcm]" readonly="True" value="15" step="0.1" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>TPRCM non retenue à la source (taxe)</label>
                                            <input type="text" id="is_tprcm_non_retn_tax" class="form-control calculated-field" readonly="True" value="0">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Surtaxe progressive due (montant)</label>
                                            <input type="number" id="is_surtax_progress" class="form-control calculated-field" value="" placeholder="0" oninput="recalculerDSF()">
                                        </div>
                                        <div class="form-group">
                                            <label>Taux (60% par défaut)</label>
                                            <input type="number" id="is_taux_surtax_progress" name="form_data[is_taux_surtax_progress]" readonly="True" value="60" step="0.1" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Surtaxe progressive due (Taxe)</label>
                                            <input type="text" id="is_surtax_progress_tax" class="form-control calculated-field" readonly="True" value="0">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Déduction de la TPRCM retenue à la source</label>
                                            <input type="number" id="is_deduction_TPRCM" class="form-control calculated-field" value="" placeholder="0" oninput="recalculerDSF()">
                                        </div>
                                        <div class="form-group">
                                            <label>Autres déductions</label>
                                            <input type="number" id="is_autres_deduction" class="form-control calculated-field" value="" placeholder="0" oninput="recalculerDSF()">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Impôts nets dus</label>
                                            <input type="number" id="is_impot_net_dus" class="form-control calculated-field" readonly="True" value="0">
                                        </div>
                                        <div class="form-group">
                                            <label>Centimes additionnels communaux (10%)</label>
                                            <input type="number" id="is_cac" class="form-control calculated-field" readonly="True" value="">
                                        </div>
                                        <div class="form-group">
                                            <label>TOTAL DE L'IMPOT</label>
                                            <input type="number" id="is_total_impot" class="form-control calculated-field" readonly="True" value="0">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Acomptes versés</label>
                                        <input type="number" id="is_acomptes" name="form_data[is_acomptes]" value="" placeholder="0" oninput="recalculerDSF()" class="form-control">
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Impôt Net à Payer</label>
                                            <input type="text" id="is_net_a_payer" class="form-control calculated-field" readonly="True" value="0">
                                        </div>
                                        <div class="form-group">
                                            <label>Crédit d'Impôt</label>
                                            <input type="text" id="is_credit_impot" class="form-control calculated-field" readonly="True" value="0">
                                        </div>
                                    </div>
                                </div>

                                <!-- ÉTAPE 5 : TVA & DROITS D'ACCISES -->
                                <div class="form-section" id="step-5">
                                    <h2 class="section-title">🔎 TAXE SUR LA VALEUR AJOUTEE - DECLARTION ANNUELLE</h2>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Base TVA taux normal (19.25%)</label>
                                            <input type="number" id="tva_base_normale" name="form_data[tva_base_normale]" value="" placeholder="0" oninput="recalculerDSF()" class="form-control">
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
                                            <input type="number" id="accise_base_1" name="form_data[accise_base_1]" value="" placeholder="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Taux 1 (%)</label>
                                            <input type="number" id="accise_taux_1" name="form_data[accise_taux_1]" value="" placeholder="0" step="0.01" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Montant 1</label>
                                            <input type="text" id="accise_montant_1" class="form-control calculated-field" readonly="True" value="0">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Produit 2</label>
                                            <input type="text" id="accise_produit_2" name="form_data[accise_produit_2]" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Base taxable 2</label>
                                            <input type="number" id="accise_base_2" name="form_data[accise_base_2]" value="" placeholder="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Taux 2 (%)</label>
                                            <input type="number" id="accise_taux_2" name="form_data[accise_taux_2]" value="" placeholder="0" step="0.01" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Montant 2</label>
                                            <input type="text" id="accise_montant_2" class="form-control calculated-field" readonly="True" value="0">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Produit 3</label>
                                            <input type="text" id="accise_produit_3" name="form_data[accise_produit_3]" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Base taxable 3</label>
                                            <input type="number" id="accise_base_3" name="form_data[accise_base_3]" value="" placeholder="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Taux 3 (%)</label>
                                            <input type="number" id="accise_taux_3" name="form_data[accise_taux_3]" value="" placeholder="0" step="0.01" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Montant 3</label>
                                            <input type="text" id="accise_montant_3" class="form-control calculated-field" readonly="True" value="0">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group" style="flex:1">
                                            <label>Total Abattement</label>
                                            <input type="text" id="total_abattement" class="form-control calculated-field" readonly value="0">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group" style="flex:1">
                                            <label>Base Nette Taxable produit 1</label>
                                            <input type="number" id="is_base_nette_tax_prod1" class="form-control calculated-field" readonly="True" value="0">
                                        </div>
                                        <div class="form-group" style="flex:1">
                                            <label>Taux</label>
                                            <input type="number" id="accise_taux_4" class="form-control calculated-field" placeholder="0" oninput="recalculerDSF()" value="">
                                        </div>
                                        <div class="form-group" style="flex:1">
                                            <label>Montant des droits</label>
                                            <input type="number" id="is_montant_droits_1" class="form-control calculated-field" readonly="True" value="0">
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group" style="flex:1">
                                            <label>Base Nette Taxable produit 2</label>
                                            <input type="number" id="is_base_nette_tax_prod2" class="form-control calculated-field" readonly="True" value="0">
                                        </div>
                                        <div class="form-group" style="flex:1">
                                            <label>Taux</label>
                                            <input type="number" id="accise_taux_5" class="form-control calculated-field" placeholder="0" oninput="recalculerDSF()" value="">
                                        </div>
                                        <div class="form-group" style="flex:1">
                                            <label>Montant des droits</label>
                                            <input type="number" id="is_montant_droits_2" class="form-control calculated-field" readonly="True" value="0">
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group" style="flex:1">
                                            <label>Base Nette Taxable produit 3</label>
                                            <input type="number" id="is_base_nette_tax_prod3" class="form-control calculated-field" readonly="True" value="0">
                                        </div>
                                        <div class="form-group" style="flex:1">
                                            <label>Taux</label>
                                            <input type="number" id="accise_taux_6" class="form-control calculated-field" placeholder="0" oninput="recalculerDSF()" value="">
                                        </div>
                                        <div class="form-group" style="flex:1">
                                            <label>Montant des droits</label>
                                            <input type="number" id="is_montant_droits_3" class="form-control calculated-field" readonly="True" value="0">
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group" style="flex:1">
                                            <label>Total Base Nette Taxable</label>
                                            <input type="number" id="is_total_base_nette_tax" class="form-control calculated-field" readonly="True" value="0">
                                        </div>
                                        <div class="form-group" style="flex:1">
                                            <label>Montant Total des droits D'accises</label>
                                            <input type="number" id="is_montant_total_droits" class="form-control calculated-field" readonly="True" value="0">
                                        </div>
                                    </div>
                                </div>

                                <!-- ÉTAPE 6 : VERSEMENTS & ACOMPTES -->
                                <div class="form-section" id="step-6">
                                    <h2 class="section-title">💳 Versements & Acomptes</h2>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Précompte sur achats (Total)</label>
                                            <input type="number" id="versement_precompte" name="form_data[versement_precompte]" value="" placeholder="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Acompte IS - Principal (Total)</label>
                                            <input type="number" id="versement_acompte_prin" name="form_data[versement_acompte_prin]" value="" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Centimes Additionnels communaux</label>
                                            <input type="number" id="is_ccx" name="form_data[is_ccx]" value="0" readonly="True" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Contribution CRTV (Total)</label>
                                            <input type="number" id="is_crtv" name="form_data[is_crtv]" value="" placeholder="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Autres prélèvements(Total)</label>
                                            <input type="number" id="is_autre_prelev" name="form_data[is_autre_prelev]" value="" placeholder="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Total Versements</label>
                                        <input type="text" id="total_versements" class="form-control calculated-field" readonly="True" value="0">
                                    </div>
                                </div>

                                <!-- ÉTAPE 7 : NOTES ANNEXES -->
                                <div class="form-section" id="step-7">
                                    <h2 class="section-title">📝 Notes Annexes</h2>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Matériel, mobilier, cautions (montant total)</label>
                                            <input type="number" id="note1_total" name="form_data[note1_total]" value="" placeholder="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Stocks (Montant total)</label>
                                            <input type="number" id="note2_total" name="form_data[note2_total]" value="" placeholder="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Créances totales (Montant total)</label>
                                            <input type="number" id="note3_creances_total" name="form_data[note3_creances_total]" value="" placeholder="0" oninput="recalculerDSF()" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Dettes Fournisseurs (Montant total)</label>
                                            <input type="number" id="note3_dettes_total" name="form_data[note3_dettes_total]" value="" placeholder="0" oninput="recalculerDSF()" class="form-control">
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

    {{-- <script src="{{ asset('js/declaration_calcul.js') }}"></script>
    <script src="{{ asset('js/autosave.js') }}"></script> --}}
    <!-- At the bottom of your blade file, before </body> -->
<script>
    function setField(id, value) {
        const el = document.getElementById(id);
        if (!el) return;
        try {
            if ('value' in el) el.value = value;
            else el.textContent = value;
        } catch (e) {
            console.warn("Impossible d'écrire sur " + id + " :", e);
        }
    }

    function recalculerDSF() {
        console.log('recalculerDSF called!');

        try {
            // Bilans - Total Actif (exercice N)
            const actif_n = (
                parseFloat(document.getElementById('actif_immobilisations_n')?.value || 0) +
                parseFloat(document.getElementById('actif_stocks_n')?.value || 0) +
                parseFloat(document.getElementById('actif_clients_n')?.value || 0) +
                parseFloat(document.getElementById('actif_caisse_n')?.value || 0) +
                parseFloat(document.getElementById('actif_banque_n')?.value || 0)
            );
            console.log('Calculated actif_n:', actif_n);
            console.log('Field exists?', document.getElementById('total_actif_n'));

            setField('total_actif_n', actif_n.toFixed(2));

            console.log('After setField, value is:', document.getElementById('total_actif_n').value);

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
            setField('cr_total_recettes', totalRecettes.toFixed(2));


            const achats = parseFloat(document.getElementById('cr_achats')?.value || 0);
            const loyers = parseFloat(document.getElementById('cr_loyers')?.value || 0);
            const salaires = parseFloat(document.getElementById('cr_salaires')?.value || 0);
            const impots = parseFloat(document.getElementById('cr_impots')?.value || 0);
            const materiels = parseFloat(document.getElementById('cr_materiels')?.value || 0);
            const matieres = parseFloat(document.getElementById('cr_matières')?.value || 0);
            const autresCharges = parseFloat(document.getElementById('cr_autres_charges')?.value || 0);
            const totalCharges = achats + loyers + salaires + impots + materiels + matieres + autresCharges;

            setField('cr_total_charges', totalCharges.toFixed(2));

            const dotations = parseFloat(document.getElementById('cr_dotations')?.value || 0);
            const resultat = totalRecettes - totalCharges - dotations;

            setField('cr_resultat', resultat.toFixed(2));

            // CALCULS FISCAUX
            const beneficeFiscalDef = parseFloat(document.getElementById('is_benefice_definitif')?.value || 0);
            const tauxIS = parseFloat(document.getElementById('is_taux')?.value || 30) / 100;
            const tprcmNonRetn = parseFloat(document.getElementById('is_tprcm_non_retn')?.value || 0);
            const tauxTprcm = parseFloat(document.getElementById('is_taux_tprcm')?.value || 15) / 100;
            const surtaxeProgressive = parseFloat(document.getElementById('is_surtax_progress')?.value || 0);
            const tauxSurtaxeProgress = parseFloat(document.getElementById('is_taux_surtax_progress')?.value || 60) / 100;
            const deductionTprcm = parseFloat(document.getElementById('is_deduction_TPRCM')?.value || 0);
            const autresDeduction = parseFloat(document.getElementById('is_autres_deduction')?.value || 0);

            const impotSurSociete = beneficeFiscalDef * tauxIS;
            const impotTprcmNonRetn = tprcmNonRetn * tauxTprcm;
            const impotSurtaxeProgressive = surtaxeProgressive * tauxSurtaxeProgress;
            setField('is_montant_brut', impotSurSociete.toFixed(2));
            setField('is_tprcm_non_retn_tax', impotTprcmNonRetn.toFixed(2));
            setField('is_surtax_progress_tax', impotSurtaxeProgressive.toFixed(2));

            const impotNetDus = impotSurSociete + impotTprcmNonRetn + impotSurtaxeProgressive + deductionTprcm + autresDeduction;
            const cac = impotNetDus * 10 / 100;
            const totalImpot = impotNetDus + cac;
            setField('is_impot_net_dus', impotNetDus.toFixed(2));
            setField('is_cac', cac.toFixed(2));
            setField('is_total_impot', totalImpot.toFixed(2));

            const acomptes = parseFloat(document.getElementById('is_acomptes')?.value || 0);
            const netAPayer = Math.max(0, totalImpot - acomptes);
            const credit = totalImpot - acomptes < 0 ? Math.abs(totalImpot - acomptes) : 0;

            setField('is_net_a_payer', netAPayer.toFixed(2));
            setField('is_credit_impot', credit.toFixed(2));

            // TVA
            const baseNormale = parseFloat(document.getElementById('tva_base_normale')?.value || 0);
            const tvaCollectee = baseNormale * 0.1925;
            setField('tva_collectee', tvaCollectee.toFixed(2));


            const acciseBase1 = parseFloat(document.getElementById('accise_base_1')?.value || 0);
            const acciseTaux1 = parseFloat(document.getElementById('accise_taux_1')?.value || 0) / 100;
            const acciseMontant1 = acciseBase1 * acciseTaux1;
            setField('accise_montant_1', acciseMontant1.toFixed(2));

            const acciseBase2 = parseFloat(document.getElementById('accise_base_2')?.value || 0);
            const acciseTaux2 = parseFloat(document.getElementById('accise_taux_2')?.value || 0) / 100;
            const acciseMontant2 = acciseBase2 * acciseTaux2;
            setField('accise_montant_2', acciseMontant2.toFixed(2));

            const acciseBase3 = parseFloat(document.getElementById('accise_base_3')?.value || 0);
            const acciseTaux3 = parseFloat(document.getElementById('accise_taux_3')?.value || 0) / 100;
            const acciseMontant3 = acciseBase3 * acciseTaux3;
            setField('accise_montant_3', acciseMontant3.toFixed(2));

            const totalAcciseMontant = acciseMontant1 + acciseMontant2 + acciseMontant3;
            setField('total_abattement', totalAcciseMontant.toFixed(2));

            const baseNettetaxProduit1 = acciseBase1 - acciseMontant1;
            const baseNettetaxProduit2 = acciseBase2 - acciseMontant2;
            const baseNettetaxProduit3 = acciseBase3 - acciseMontant3;
            const totalBaseNetteTaxable = baseNettetaxProduit1 + baseNettetaxProduit2 + baseNettetaxProduit3;
            setField('is_base_nette_tax_prod1', baseNettetaxProduit1.toFixed(2));
            setField('is_base_nette_tax_prod2', baseNettetaxProduit2.toFixed(2));
            setField('is_base_nette_tax_prod3', baseNettetaxProduit3.toFixed(2));
            setField('is_total_base_nette_tax', totalBaseNetteTaxable.toFixed(2));

            const acciseTaux4 = parseFloat(document.getElementById('accise_taux_4')?.value || 0) / 100;
            const montandDesDroits1 = baseNettetaxProduit1 * acciseTaux4;
            setField('is_montant_droits_1', montandDesDroits1.toFixed(2));

            const acciseTaux5 = parseFloat(document.getElementById('accise_taux_5')?.value || 0) / 100;
            const montandDesDroits2 = baseNettetaxProduit2 * acciseTaux5;
            setField('is_montant_droits_2', montandDesDroits2.toFixed(2));

            const acciseTaux6 = parseFloat(document.getElementById('accise_taux_6')?.value || 0) / 100;
            const montandDesDroits3 = baseNettetaxProduit3 * acciseTaux6;
            setField('is_montant_droits_3', montandDesDroits3.toFixed(2));
            
            const montantTotalDroits = montandDesDroits1 + montandDesDroits2 + montandDesDroits3;
            setField('is_montant_total_droits', montantTotalDroits.toFixed(2));

            //VERSEMENTS & ACCOMPTES
            const precompteAchat = parseFloat(document.getElementById('versement_precompte')?.value || 0);
            const accomptePrinc = parseFloat(document.getElementById('versement_acompte_prin')?.value || 0);
            const cca = accomptePrinc * 10 / 100;
             setField('is_ccx', cca.toFixed(2));
            const contributionCrtv = parseFloat(document.getElementById('is_crtv')?.value || 0);
            const autrePrelev = parseFloat(document.getElementById('is_autre_prelev')?.value || 0);

            const totalVersmnt = precompteAchat + accomptePrinc + cca + contributionCrtv + autrePrelev;
             setField('total_versements', totalVersmnt.toFixed(2));

            // APERÇU FINAL - utiliser setField pour écrire quel que soit le type d'élément
            setField('recap_ca', ventes.toLocaleString() + ' FCFA');
            setField('recap_resultat', resultat.toLocaleString() + ' FCFA');
            setField('recap_impot', impotNetDus.toLocaleString() + ' FCFA');
            // Harmonisation: utiliser `recap_tva` (la vue utilise cet id)
            setField('recap_tva', tvaCollectee.toLocaleString() + ' FCFA');

        } catch (e) {
            console.error('Erreur calcul:', e);
        }// ... your full function here
}
</script>
</body>

</html>
