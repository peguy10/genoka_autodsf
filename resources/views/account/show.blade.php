<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoDSF - Paramètres</title>
   @include('admin_style.setting')
    <script>
        function switchTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            document.querySelectorAll('.tab-button').forEach(btn => {
                btn.classList.remove('active');
            });

            // Show selected tab
            document.getElementById(tabName).classList.add('active');
            event.target.classList.add('active');
        }
    </script>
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
                <h1 class="page-title">⚙️ Paramètres</h1>

                <div class="tabs-container">
                    <div class="tabs-header">
                        <button class="tab-button active" onclick="switchTab('profile')">Profil</button>
                        <button class="tab-button" onclick="switchTab('organization')">Organisation</button>
                        <button class="tab-button" onclick="switchTab('notifications')">Notifications</button>
                        <button class="tab-button" onclick="switchTab('security')">Sécurité</button>
                    </div>

                    <!-- Profil Tab -->
                    <div id="profile" class="tab-content active">
                        <h2 class="section-title">👤 Informations du Profil</h2>

                        <div class="photo-upload">
                            @php
                            $initials = collect(explode(' ', Auth::user()->name))->map(function($word) {
                                return strtoupper(substr($word, 0, 1));
                            })->join('');
                        @endphp
                            <div class="profile-photo">{{ $initials }}</div>
                            <div>
                                {{-- <button class="btn btn-secondary">Changer la Photo</button>
                                <p style="color: #666; font-size: 13px; margin-top: 8px;">JPG, PNG ou GIF - Max 2MB</p> --}}
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Prénom</label>
                                <input type="text" value="{{ Auth::user()->name }}">
                            </div>
                            <div class="form-group">
                                <label>Nom</label>
                                <input type="text" value="{{ Auth::user()->name }}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Adresse Email</label>
                            <input type="email" value="{{ Auth::user()->email }}">
                        </div>

                        <div class="form-group">
                            <label>Téléphone</label>
                            <input type="tel" value="{{ Auth::user()->phone ?? '06 12 34 56 78' }}">
                        </div>

                        <div class="form-group">
                            <label>Poste / Fonction</label>
                            <input type="text" value="Directeur Financier">
                        </div>

                        <button class="btn btn-primary">Enregistrer les Modifications</button>
                    </div>

                    <!-- Organisation Tab -->
                    <div id="organization" class="tab-content">
                        <h2 class="section-title">🏢 Informations de l'Organisation</h2>

                        <div class="info-card">
                            <strong>💡 Astuce:</strong> Ces informations seront utilisées pour pré-remplir vos déclarations fiscales.
                        </div>

                        <div class="form-group">
                            <label>Nom de l'Entreprise</label>
                            <input type="text" value="AutoDSF SARL">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Numéro SIRET</label>
                                <input type="text" value="123 456 789 00012">
                            </div>
                            <div class="form-group">
                                <label>Numéro TVA</label>
                                <input type="text" value="FR12 345678901">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Type d'Entreprise</label>
                            <select>
                                <option>SARL</option>
                                <option>SAS</option>
                                <option>SA</option>
                                <option>Auto-entrepreneur</option>
                                <option>Autre</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Adresse</label>
                            <input type="text" value="123 Rue de la République">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Ville</label>
                                <input type="text" value="Paris">
                            </div>
                            <div class="form-group">
                                <label>Code Postal</label>
                                <input type="text" value="75001">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Fin d'Année Fiscale</label>
                            <input type="date" value="2024-12-31">
                        </div>

                        <button class="btn btn-primary">Enregistrer les Modifications</button>
                    </div>

                    <!-- Notifications Tab -->
                    <div id="notifications" class="tab-content">
                        <h2 class="section-title">🔔 Préférences de Notification</h2>

                        <p style="color: #666; margin-bottom: 20px;">Choisissez comment vous souhaitez recevoir les notifications pour chaque type d'événement.</p>

                        <table class="notification-table">
                            <thead>
                                <tr>
                                    <th>Type de Notification</th>
                                    <th style="text-align: center;">Email</th>
                                    <th style="text-align: center;">SMS</th>
                                    <th style="text-align: center;">Dashboard</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>Rappels d'Échéance</strong></td>
                                    <td style="text-align: center;"><input type="checkbox" checked></td>
                                    <td style="text-align: center;"><input type="checkbox" checked></td>
                                    <td style="text-align: center;"><input type="checkbox" checked></td>
                                </tr>
                                <tr>
                                    <td><strong>Validation de Déclaration</strong></td>
                                    <td style="text-align: center;"><input type="checkbox" checked></td>
                                    <td style="text-align: center;"><input type="checkbox"></td>
                                    <td style="text-align: center;"><input type="checkbox" checked></td>
                                </tr>
                                <tr>
                                    <td><strong>Résultats d'Audit</strong></td>
                                    <td style="text-align: center;"><input type="checkbox" checked></td>
                                    <td style="text-align: center;"><input type="checkbox"></td>
                                    <td style="text-align: center;"><input type="checkbox" checked></td>
                                </tr>
                                <tr>
                                    <td><strong>Confirmations de Paiement</strong></td>
                                    <td style="text-align: center;"><input type="checkbox" checked></td>
                                    <td style="text-align: center;"><input type="checkbox" checked></td>
                                    <td style="text-align: center;"><input type="checkbox" checked></td>
                                </tr>
                                <tr>
                                    <td><strong>Synchronisation Genuka</strong></td>
                                    <td style="text-align: center;"><input type="checkbox" checked></td>
                                    <td style="text-align: center;"><input type="checkbox"></td>
                                    <td style="text-align: center;"><input type="checkbox" checked></td>
                                </tr>
                                <tr>
                                    <td><strong>Mises à Jour Système</strong></td>
                                    <td style="text-align: center;"><input type="checkbox"></td>
                                    <td style="text-align: center;"><input type="checkbox"></td>
                                    <td style="text-align: center;"><input type="checkbox" checked></td>
                                </tr>
                                <tr>
                                    <td><strong>Nouveaux Utilisateurs</strong></td>
                                    <td style="text-align: center;"><input type="checkbox" checked></td>
                                    <td style="text-align: center;"><input type="checkbox"></td>
                                    <td style="text-align: center;"><input type="checkbox" checked></td>
                                </tr>
                            </tbody>
                        </table>

                        <button class="btn btn-primary" style="margin-top: 25px;">Enregistrer les Préférences</button>
                    </div>

                    <!-- Sécurité Tab -->
                    <div id="security" class="tab-content">
                        <h2 class="section-title">🔒 Sécurité du Compte</h2>

                        <div class="info-card">
                            <strong>🔐 Important:</strong> Nous recommandons fortement d'activer l'authentification à deux facteurs pour protéger votre compte.
                        </div>

                        <h3 style="font-size: 16px; font-weight: 600; margin: 25px 0 15px 0;">Changer le Mot de Passe</h3>

                        <div class="form-group">
                            <label>Mot de Passe Actuel</label>
                            <input type="password" placeholder="••••••••">
                        </div>

                        <div class="form-group">
                            <label>Nouveau Mot de Passe</label>
                            <input type="password" placeholder="••••••••">
                        </div>

                        <div class="form-group">
                            <label>Confirmer le Nouveau Mot de Passe</label>
                            <input type="password" placeholder="••••••••">
                        </div>

                        <button class="btn btn-primary">Mettre à Jour le Mot de Passe</button>

                        <h3 style="font-size: 16px; font-weight: 600; margin: 35px 0 15px 0;">Authentification à Deux Facteurs (2FA)</h3>

                        <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                            <p style="color: #666; margin-bottom: 15px;">L'authentification à deux facteurs ajoute une couche de sécurité supplémentaire à votre compte.</p>
                            <button class="btn btn-secondary">Activer 2FA</button>
                        </div>

                        <h3 style="font-size: 16px; font-weight: 600; margin: 35px 0 15px 0;">Sessions Actives</h3>

                        <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #e0e0e0;">
                                <div>
                                    <strong style="display: block; margin-bottom: 5px;">💻 Windows - Chrome</strong>
                                    <span style="color: #666; font-size: 13px;">Paris, France • Actuelle</span>
                                </div>
                                <span style="color: #059669; font-size: 13px; font-weight: 600;">✓ Session actuelle</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <strong style="display: block; margin-bottom: 5px;">📱 iPhone - Safari</strong>
                                    <span style="color: #666; font-size: 13px;">Paris, France • Il y a 2 heures</span>
                                </div>
                                <button class="btn btn-danger" style="padding: 6px 12px; font-size: 12px;">Déconnecter</button>
                            </div>
                        </div>

                        <div class="danger-zone">
                            <div class="danger-title">⚠️ Zone de Danger</div>
                            <p class="danger-text">La suppression de votre compte est irréversible. Toutes vos données seront définitivement supprimées.</p>
                            <button class="btn btn-danger">Supprimer mon Compte</button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <a href="/" class="back-link">← Index</a>
</body>
</html>
