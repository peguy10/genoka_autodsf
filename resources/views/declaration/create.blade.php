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

                <div class="wizard-container">
                    <div class="wizard-header">
                        <div class="wizard-steps">
                            <div class="wizard-step active">
                                <div class="step-number">1</div>
                                <div class="step-label">Informations</div>
                                <div class="step-line"></div>
                            </div>
                            <div class="wizard-step">
                                <div class="step-number">2</div>
                                <div class="step-label">Données</div>
                                <div class="step-line"></div>
                            </div>
                            <div class="wizard-step">
                                <div class="step-number">3</div>
                                <div class="step-label">Audit</div>
                            </div>
                        </div>
                    </div>

                    <div class="wizard-body">
                        <!-- Étape 1: Informations Générales -->
                        <div class="form-section active">
                            <h2 class="section-title">📄 Informations Générales</h2>

                            <div class="form-row">
                                <div class="form-group">
                                    <label>Type de Déclaration</label>
                                    <select>
                                        <option>DSF (Déclaration Sociale des Professionnels)</option>
                                        <option>TVA</option>
                                        <option>IS (Impôt sur les Sociétés)</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Année Fiscale</label>
                                    <select>
                                        <option>2024</option>
                                        <option>2023</option>
                                        <option>2022</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label>Période</label>
                                    <select>
                                        <option>Q1 (Janvier - Mars)</option>
                                        <option>Q2 (Avril - Juin)</option>
                                        <option>Q3 (Juillet - Septembre)</option>
                                        <option>Q4 (Octobre - Décembre)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label>Date de Début</label>
                                    <input type="date" value="2024-01-01">
                                </div>
                                <div class="form-group">
                                    <label>Date de Fin</label>
                                    <input type="date" value="2024-03-31">
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Notes (Optionnel)</label>
                                <textarea rows="3" placeholder="Ajouter des notes sur cette déclaration..."></textarea>
                            </div>
                        </div>

                        <!-- Étape 2: Données Financières -->
                        <div class="form-section">
                            <h2 class="section-title">💰 Données Financières</h2>

                            <div class="form-group">
                                <label>Source des Données</label>
                                <div class="radio-group">
                                    <div class="radio-option">
                                        <input type="radio" id="manual" name="source" value="manual">
                                        <label for="manual">Saisie Manuelle</label>
                                    </div>
                                    <div class="radio-option">
                                        <input type="radio" id="genuka" name="source" value="genuka" checked>
                                        <label for="genuka">Genuka API</label>
                                    </div>
                                    <div class="radio-option">
                                        <input type="radio" id="file" name="source" value="file">
                                        <label for="file">Import Fichier</label>
                                    </div>
                                </div>
                            </div>

                            <button class="btn btn-secondary sync-btn">
                                <span>🔄</span>
                                <span>Synchroniser avec Genuka</span>
                            </button>

                            <div class="alert alert-success">
                                <span class="alert-icon">✓</span>
                                <div>
                                    <strong>Synchronisation réussie</strong><br>
                                    <small>150 factures et 450 ventes importées depuis Genuka API</small>
                                </div>
                            </div>

                            <div class="summary-card">
                                <div class="summary-row">
                                    <span class="summary-label">Revenus Totaux</span>
                                    <span class="summary-value">245,000.00 €</span>
                                </div>
                                <div class="summary-row">
                                    <span class="summary-label">Dépenses Totales</span>
                                    <span class="summary-value">120,000.00 €</span>
                                </div>
                                <div class="summary-row">
                                    <span class="summary-label">Revenu Imposable</span>
                                    <span class="summary-value" style="color: #10b981;">125,000.00 €</span>
                                </div>
                                <div class="summary-row">
                                    <span class="summary-label">Montant de la Taxe (20%)</span>
                                    <span class="summary-value" style="color: #667eea; font-size: 20px;">25,000.00 €</span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Détails des Revenus</label>
                                <textarea rows="3" placeholder="Ventilation des revenus par catégorie...">Ventes produits: 180,000 €
Services: 45,000 €
Autres revenus: 20,000 €</textarea>
                            </div>

                            <div class="form-group">
                                <label>Détails des Dépenses</label>
                                <textarea rows="3" placeholder="Ventilation des dépenses...">Salaires: 70,000 €
Loyer: 20,000 €
Marketing: 30,000 €</textarea>
                            </div>
                        </div>

                        <!-- Étape 3: Audit -->
                        <div class="form-section">
                            <h2 class="section-title">🔍 Audit Automatique</h2>

                            <div class="alert alert-success">
                                <span class="alert-icon">✓</span>
                                <div>
                                    <strong>Vérification terminée</strong><br>
                                    <small>15 contrôles réussis - Aucune erreur critique détectée</small>
                                </div>
                            </div>

                            <div class="alert alert-warning">
                                <span class="alert-icon">⚠️</span>
                                <div>
                                    <strong>2 avertissements trouvés</strong><br>
                                    <small>Veuillez examiner les points suivants avant soumission</small>
                                </div>
                            </div>

                            <div class="audit-result warning">
                                <div class="audit-header">
                                    <span style="font-size: 24px;">⚠️</span>
                                    <span class="audit-title">Seuil Dépassé - Revenu Supérieur</span>
                                </div>
                                <div class="audit-description">
                                    Votre revenu est supérieur de <strong>15%</strong> par rapport à la même période de l'année précédente.<br>
                                    <strong>2024 Q1:</strong> 245,000 € | <strong>2023 Q1:</strong> 213,000 €<br><br>
                                    <strong>Recommandation:</strong> Préparez des justificatifs pour expliquer cette augmentation.
                                </div>
                            </div>

                            <div class="audit-result warning">
                                <div class="audit-header">
                                    <span style="font-size: 24px;">⚠️</span>
                                    <span class="audit-title">Dépense Inhabituelle Détectée</span>
                                </div>
                                <div class="audit-description">
                                    La catégorie <strong>Marketing</strong> présente une dépense anormalement élevée: <strong>50,000 €</strong><br>
                                    (Moyenne habituelle: ~20,000 €)<br><br>
                                    <strong>Recommandation:</strong> Vérifiez et joignez les factures correspondantes.
                                </div>
                            </div>

                            <div class="summary-card" style="margin-top: 30px;">
                                <h3 style="margin-bottom: 15px; color: #1a202c;">📄 Résumé de la Déclaration</h3>
                                <div class="summary-row">
                                    <span class="summary-label">Type</span>
                                    <span class="summary-value">DSF 2024 - Q1</span>
                                </div>
                                <div class="summary-row">
                                    <span class="summary-label">Période</span>
                                    <span class="summary-value">01/01/2024 - 31/03/2024</span>
                                </div>
                                <div class="summary-row">
                                    <span class="summary-label">Revenu Imposable</span>
                                    <span class="summary-value">125,000.00 €</span>
                                </div>
                                <div class="summary-row" style="background: #f0f9ff; padding: 15px; border-radius: 8px; margin-top: 10px;">
                                    <span class="summary-label" style="color: #667eea;">Taxe à Payer</span>
                                    <span class="summary-value" style="color: #667eea; font-size: 24px;">25,000.00 €</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="wizard-footer">
                        <button class="btn btn-outline">← Précédent</button>
                        <div style="display: flex; gap: 15px;">
                            <button class="btn btn-secondary">Enregistrer Brouillon</button>
                            <button class="btn btn-primary">Suivant →</button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <a href="index.html" class="back-link">← Index</a>
</body>
</html>
