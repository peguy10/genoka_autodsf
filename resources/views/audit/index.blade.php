<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoDSF - Résultats d'Audit</title>
    @include('admin_style.auditcss')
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
                <div class="page-header">
                    <div>
                        <a href="05-declaration-detail.html" style="color: #667eea; text-decoration: none; font-size: 14px; font-weight: 600; margin-bottom: 10px; display: inline-block;">← Retour à la déclaration</a>
                        <h1 class="page-title">🔍 Résultats d'Audit - DSF 2024 Q1</h1>
                    </div>
                    <button class="btn btn-secondary">📄 Exporter Rapport</button>
                </div>

                <div class="filters-bar">
                    <div class="filter-group">
                        <label>Gravité</label>
                        <select>
                            <option>Toutes les gravités</option>
                            <option>Critique</option>
                            <option>Avertissement</option>
                            <option>Information</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Catégorie</label>
                        <select>
                            <option>Toutes les catégories</option>
                            <option>Calcul</option>
                            <option>Cohérence</option>
                            <option>Seuil</option>
                            <option>Doublons</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Statut</label>
                        <select>
                            <option>Tous les statuts</option>
                            <option>Ouvert</option>
                            <option>Résolu</option>
                            <option>Ignoré</option>
                        </select>
                    </div>
                </div>

                <div class="summary-stats">
                    <div class="stat-card">
                        <div class="stat-icon">✓</div>
                        <div class="stat-value" style="color: #059669;">15</div>
                        <div class="stat-label">Contrôles Réussis</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">🔴</div>
                        <div class="stat-value" style="color: #dc2626;">0</div>
                        <div class="stat-label">Erreurs Critiques</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">⚠️</div>
                        <div class="stat-value" style="color: #f59e0b;">2</div>
                        <div class="stat-label">Avertissements</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">ℹ️</div>
                        <div class="stat-value" style="color: #3b82f6;">0</div>
                        <div class="stat-label">Informations</div>
                    </div>
                </div>

                <div class="success-banner">
                    <span class="success-icon">✓</span>
                    <div class="success-content">
                        <h3>Aucune Erreur Critique Détectée</h3>
                        <p>Votre déclaration ne présente aucune erreur bloquante. Examinez les avertissements ci-dessous avant soumission.</p>
                    </div>
                </div>

                <div class="audit-card warning">
                    <div class="audit-header">
                        <span class="audit-icon">⚠️</span>
                        <div class="audit-content">
                            <span class="audit-category">Seuil</span>
                            <h3 class="audit-title">Augmentation de Revenu Significative</h3>
                        </div>
                    </div>

                    <p class="audit-description">
                        Le revenu déclaré pour cette période présente une augmentation significative par rapport à la même période de l'année précédente. Bien que cela ne constitue pas une erreur, cela peut attirer l'attention des services fiscaux.
                    </p>

                    <div class="audit-details">
                        <div class="detail-row">
                            <span class="detail-label">Période Actuelle (2024 Q1)</span>
                            <span class="detail-value" style="color: #059669;">245,000 €</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Période Précédente (2023 Q1)</span>
                            <span class="detail-value">213,000 €</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Variation</span>
                            <span class="detail-value" style="color: #f59e0b;">+32,000 € (+15.0%)</span>
                        </div>
                    </div>

                    <div class="audit-recommendation">
                        <div class="recommendation-label">💡 Recommandation</div>
                        <div class="recommendation-text">
                            Préparez une note explicative justifiant cette augmentation (nouveau contrat, expansion, nouveau marché, etc.) et conservez les documents justificatifs (contrats, factures, etc.).
                        </div>
                    </div>

                    <div class="audit-actions">
                        <button class="action-btn action-resolve">Marquer comme Résolu</button>
                        <button class="action-btn action-ignore">Ignorer</button>
                        <button class="action-btn action-details">Ajouter Note</button>
                    </div>
                </div>

                <div class="audit-card warning">
                    <div class="audit-header">
                        <span class="audit-icon">⚠️</span>
                        <div class="audit-content">
                            <span class="audit-category">Anomalie</span>
                            <h3 class="audit-title">Dépense Inhabituelle Détectée</h3>
                        </div>
                    </div>

                    <p class="audit-description">
                        La catégorie de dépenses <strong>Marketing</strong> présente un montant anormalement élevé par rapport à vos dépenses habituelles et à la moyenne du secteur pour une entreprise de votre taille.
                    </p>

                    <div class="audit-details">
                        <div class="detail-row">
                            <span class="detail-label">Montant Déclaré</span>
                            <span class="detail-value" style="color: #f59e0b;">50,000 €</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Moyenne Habituelle</span>
                            <span class="detail-value">20,000 €</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Variation</span>
                            <span class="detail-value" style="color: #dc2626;">+30,000 € (+150%)</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">% du Total des Dépenses</span>
                            <span class="detail-value">41.7%</span>
                        </div>
                    </div>

                    <div class="audit-recommendation">
                        <div class="recommendation-label">💡 Recommandation</div>
                        <div class="recommendation-text">
                            Vérifiez l'exactitude de ce montant et assurez-vous de disposer de toutes les factures et justificatifs correspondants. Si possible, détaillez cette dépense (campagne publicitaire, agence, etc.).
                        </div>
                    </div>

                    <div class="audit-actions">
                        <button class="action-btn action-resolve">Marquer comme Résolu</button>
                        <button class="action-btn action-ignore">Ignorer</button>
                        <button class="action-btn action-details">Ajouter Note</button>
                    </div>
                </div>

                <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-top: 30px;">
                    <h3 style="font-size: 18px; color: #059669; margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
                        <span>✓</span>
                        <span>Contrôles Réussis (15)</span>
                    </h3>
                    <ul style="color: #666; line-height: 2; padding-left: 20px;">
                        <li>Cohérence des calculs de TVA</li>
                        <li>Validation des totaux (revenus = somme des lignes)</li>
                        <li>Format des numéros de facture</li>
                        <li>Dates dans la période fiscale</li>
                        <li>Complétude des champs obligatoires</li>
                        <li>Vérification des doublons de factures</li>
                        <li>Cohérence des taux de taxe appliqués</li>
                        <li>Validation des montants négatifs</li>
                        <li>Vérification des arrondis</li>
                        <li>Conformité du format de déclaration</li>
                        <li>+ 5 autres contrôles...</li>
                    </ul>
                </div>
            </div>
        </main>
    </div>

    <a href="index.html" class="back-link">← Index</a>
</body>
</html>
