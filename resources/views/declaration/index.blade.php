<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoDSF - Liste des Déclarations</title>
    @include('admin_style.declarationcss')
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
                    <h1 class="page-title">📄 Déclarations Fiscales</h1>
                    <div class="action-bar">
                        <button class="btn-secondary">🔽 Exporter</button>
                        <a href="{{ route('declarations.create') }}" class="btn-primary">+ Nouvelle Déclaration</a>
                    </div>
                </div>

                <div class="filters-bar">
                    <div class="filter-group">
                        <label>Type</label>
                        <select>
                            <option>Tous les types</option>
                            <option>DSF</option>
                            <option>TVA</option>
                            <option>IS</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Statut</label>
                        <select>
                            <option>Tous les statuts</option>
                            <option>Brouillon</option>
                            <option>Validée</option>
                            <option>Soumise</option>
                            <option>Acceptée</option>
                            <option>Rejetée</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Année</label>
                        <select>
                            <option>2024</option>
                            <option>2023</option>
                            <option>2022</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Période</label>
                        <select>
                            <option>Toutes les périodes</option>
                            <option>Q1</option>
                            <option>Q2</option>
                            <option>Q3</option>
                            <option>Q4</option>
                        </select>
                    </div>
                </div>

                <div class="declarations-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Année</th>
                                <th>Période</th>
                                <th>Statut</th>
                                <th>Date Création</th>
                                <th>Montant Taxe</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>DSF</strong></td>
                                <td>2024</td>
                                <td>Q1</td>
                                <td><span class="status-badge status-validated">✓ Validée</span></td>
                                <td>15/03/2024</td>
                                <td><strong>25,000 €</strong></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="declaration-detail.html" class="action-btn">👁️ Voir</a>
                                        <button class="action-btn">📄 PDF</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>DSF</strong></td>
                                <td>2024</td>
                                <td>Q2</td>
                                <td><span class="status-badge status-draft">📝 Brouillon</span></td>
                                <td>01/04/2024</td>
                                <td>--</td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('declarations.create') }}" class="action-btn">✏️ Modifier</a>
                                        <button class="action-btn">🗑️ Suppr.</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>DSF</strong></td>
                                <td>2023</td>
                                <td>Q4</td>
                                <td><span class="status-badge status-submitted">📤 Soumise</span></td>
                                <td>10/01/2024</td>
                                <td><strong>24,000 €</strong></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="declaration-detail.html" class="action-btn">👁️ Voir</a>
                                        <button class="action-btn">📄 PDF</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>DSF</strong></td>
                                <td>2023</td>
                                <td>Q3</td>
                                <td><span class="status-badge status-accepted">✓ Acceptée</span></td>
                                <td>20/10/2023</td>
                                <td><strong>22,500 €</strong></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="declaration-detail.html" class="action-btn">👁️ Voir</a>
                                        <button class="action-btn">📄 PDF</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>DSF</strong></td>
                                <td>2023</td>
                                <td>Q2</td>
                                <td><span class="status-badge status-accepted">✓ Acceptée</span></td>
                                <td>15/07/2023</td>
                                <td><strong>21,800 €</strong></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="declaration-detail.html" class="action-btn">👁️ Voir</a>
                                        <button class="action-btn">📄 PDF</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>DSF</strong></td>
                                <td>2023</td>
                                <td>Q1</td>
                                <td><span class="status-badge status-rejected">❌ Rejetée</span></td>
                                <td>18/04/2023</td>
                                <td><strong>20,300 €</strong></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="declaration-detail.html" class="action-btn">👁️ Voir</a>
                                        <button class="action-btn">🔄 Corriger</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="pagination">
                    <button>← Précédent</button>
                    <span class="page-info">Page 1 sur 3</span>
                    <button>Suivant →</button>
                </div>
            </div>
        </main>
    </div>

    <a href="index.html" class="back-link">← Index</a>
</body>
</html>
