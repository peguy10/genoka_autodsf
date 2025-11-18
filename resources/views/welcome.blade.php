<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoDSF - Mockups Index</title>
    @include('admin_style.indexcss')
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🚀 AutoDSF </h1>
            <p>Plateforme Automatisée d'Assemblage DSF</p>
        </div>

        <div class="mockup-grid">
            <a href="{{ route('login') }}" class="mockup-card">
                <div class="mockup-icon">🔐</div>
                <h2>Page de Connexion</h2>
                <p>Interface d'authentification avec support 2FA</p>
                <span class="badge">Authentification</span>
            </a>

            <a href="{{ route('dashboard') }}" class="mockup-card">
                <div class="mockup-icon">📊</div>
                <h2>Tableau de Bord</h2>
                <p>Vue d'ensemble avec statistiques et métriques clés</p>
                <span class="badge">Dashboard</span>
            </a>

            <a href="{{ route('declarations.index') }}" class="mockup-card">
                <div class="mockup-icon">📄</div>
                <h2>Liste des Déclarations</h2>
                <p>Gestion complète des déclarations fiscales</p>
                <span class="badge">Déclarations</span>
            </a>

            <a href="{{ route('declarations.create') }}" class="mockup-card">
                <div class="mockup-icon">✏️</div>
                <h2>Créer une Déclaration</h2>
                <p>Formulaire multi-étapes avec validation automatique</p>
                <span class="badge">Création</span>
            </a>

            <a href="{{ route('declarations.show', ['declaration' => 1]) }}" class="mockup-card">
                <div class="mockup-icon">🔍</div>
                <h2>Détail Déclaration</h2>
                <p>Vue complète avec audit et documents</p>
                <span class="badge">Détail</span>
            </a>

            <a href="{{ route('audit-ai.index') }}" class="mockup-card">
                <div class="mockup-icon">🔎</div>
                <h2>Résultats d'Audit</h2>
                <p>Système intelligent de détection d'anomalies</p>
                <span class="badge">Audit</span>
            </a>

            <a href="genuka-sync.html" class="mockup-card">
                <div class="mockup-icon">🔄</div>
                <h2>Synchronisation Genuka</h2>
                <p>Intégration API avec suivi temps réel</p>
                <span class="badge">Intégration</span>
            </a>

            <a href="{{ route('account.show') }}" class="mockup-card">
                <div class="mockup-icon">⚙️</div>
                <h2>Paramètres</h2>
                <p>Configuration utilisateur et organisation</p>
                <span class="badge">Configuration</span>
            </a>
        </div>

        <div class="footer">
            <p>💡 Cliquez sur une carte pour voir le mockup détaillé</p>
            <p style="margin-top: 10px;">AutoDSF © 2024 - Conçu pour les PME </p>
        </div>
    </div>
</body>
</html>
