{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoDSF - Tableau de Bord</title>
    @include('admin_style.dashstyle')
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
            <div class="top-bar">
                <div style="flex: 0;"></div>
                <div class="search-bar">
                    <input type="text" placeholder="Rechercher...">
                </div>
                <div class="top-bar-actions">
                    <div class="notification-icon">
                        🔔
                        <span class="notification-badge">3</span>
                    </div>
                    <a href="{{ route('logout') }}" class="logout-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        🔐
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                    <div class="user-profile">
                        @php
                            $initials = collect(explode(' ', Auth::user()->name))->map(function($word) {
                                return strtoupper(substr($word, 0, 1));
                            })->join('');
                        @endphp
                        <div class="avatar">{{ $initials }}</div>
                        <span>{{ Auth::user()->name }}</span>
                    </div>
                </div>
            </div>

            <div class="content-area">
                <h1 class="page-title">Tableau de Bord</h1>

                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-header">
                            <span class="stat-title">Déclarations</span>
                            <span class="stat-icon">📄</span>
                        </div>
                        <div class="stat-value">24</div>
                        <div class="stat-change">↑ +3 ce mois</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <span class="stat-title">Revenus Totaux</span>
                            <span class="stat-icon">💰</span>
                        </div>
                        <div class="stat-value">245,000€</div>
                        <div class="stat-change">↑ +12% vs 2023</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <span class="stat-title">Taxes Calculées</span>
                            <span class="stat-icon">💵</span>
                        </div>
                        <div class="stat-value">49,000€</div>
                        <div class="stat-change">En attente de paiement</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <span class="stat-title">Alertes Audit</span>
                            <span class="stat-icon">⚠️</span>
                        </div>
                        <div class="stat-value">2</div>
                        <div class="stat-change">Nécessitent attention</div>
                    </div>
                </div>

                <div class="section-card">
                    <div class="section-header">
                        <h2 class="section-title">Déclarations Récentes</h2>
                        <a href="{{ route('declarations.create') }}" class="btn-primary">+ Nouvelle Déclaration</a>
                    </div>

                    <table>
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Période</th>
                                <th>Statut</th>
                                <th>Date</th>
                                <th>Montant</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>DSF 2024 - Q1</strong></td>
                                <td>Janvier - Mars 2024</td>
                                <td><span class="status-badge status-validated">✓ Validée</span></td>
                                <td>15/03/2024</td>
                                <td>25,000€</td>
                                <td><button class="action-btn">Voir</button></td>
                            </tr>
                            <tr>
                                <td><strong>DSF 2024 - Q2</strong></td>
                                <td>Avril - Juin 2024</td>
                                <td><span class="status-badge status-draft">📝 Brouillon</span></td>
                                <td>--/--/----</td>
                                <td>--</td>
                                <td><button class="action-btn">Modifier</button></td>
                            </tr>
                            <tr>
                                <td><strong>DSF 2023 - Q4</strong></td>
                                <td>Octobre - Décembre 2023</td>
                                <td><span class="status-badge status-submitted">📤 Soumise</span></td>
                                <td>10/01/2024</td>
                                <td>24,000€</td>
                                <td><button class="action-btn">Voir</button></td>
                            </tr>
                            <tr>
                                <td><strong>DSF 2023 - Q3</strong></td>
                                <td>Juillet - Septembre 2023</td>
                                <td><span class="status-badge status-validated">✓ Acceptée</span></td>
                                <td>20/10/2023</td>
                                <td>22,500€</td>
                                <td><button class="action-btn">Voir</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <a href="index.html" class="back-link">← Index</a>
</body>
</html>
