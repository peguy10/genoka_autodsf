{{-- la classe active doit etre visible que lorsque nous somme dans une page --}}
<nav class="nav-menu">
    <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">📊 Tableau de Bord</a>
    <a href="{{ route('declarations.index') }}" class="nav-item {{ request()->routeIs('declarations.index') ? 'active' : '' }}">📄 Déclarations</a>
    <a href="{{-- Temporairement désactivé : route('audit-ai.index') --}}" class="nav-item {{ request()->routeIs('audit-ai.index') ? 'active' : '' }}">🔍 Audit</a>
    <a href="#" class="nav-item">💰 Paiements</a>
    <a href="#" class="nav-item">📁 Documents</a>
    <a href="" class="nav-item">🔄 Genuka Sync</a>
    <a href="#" class="nav-item">👥 Utilisateurs</a>
    <a href="{{ route('account.show') }}" class="nav-item {{ request()->routeIs('account.show') ? 'active' : '' }}">⚙️ Paramètres</a>
</nav>
