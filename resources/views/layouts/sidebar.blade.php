@php
    $user = Auth::user();
    $currentRoute = Route::currentRouteName();
@endphp

<nav class="sidebar">
    <div class="sidebar-brand">
        <h3><span>UADB</span>Tontine</h3>
        <small style="color: rgba(255,255,255,0.5); font-size: 12px;">Système de gestion</small>
    </div>

    <ul class="sidebar-menu">
        @if($user->isAdmin())
            <li class="menu-header">Administration</li>
            <li>
                <a href="{{ route('admin.dashboard') }}" class="{{ str_starts_with($currentRoute, 'admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie"></i> Tableau de bord
                </a>
            </li>
            <li>
                <a href="{{ route('admin.organisateurs.index') }}" class="{{ str_starts_with($currentRoute, 'admin.organisateurs') ? 'active' : '' }}">
                    <i class="fas fa-users-cog"></i> Organisateurs
                </a>
            </li>
            <li>
                <a href="{{ route('admin.membres.index') }}" class="{{ str_starts_with($currentRoute, 'admin.membres') ? 'active' : '' }}">
                    <i class="fas fa-users"></i> Membres
                </a>
            </li>
            <li>
                <a href="{{ route('admin.tontines.index') }}" class="{{ str_starts_with($currentRoute, 'admin.tontines') ? 'active' : '' }}">
                    <i class="fas fa-hand-holding-usd"></i> Tontines
                </a>
            </li>
        @endif

        @if($user->isOrganisateur())
            <li class="menu-header">Organisateur</li>
            <li>
                <a href="{{ route('organisateur.dashboard') }}" class="{{ str_starts_with($currentRoute, 'organisateur.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie"></i> Tableau de bord
                </a>
            </li>
            <li>
                <a href="{{ route('organisateur.tontines.index') }}" class="{{ str_starts_with($currentRoute, 'organisateur.tontines') ? 'active' : '' }}">
                    <i class="fas fa-hand-holding-usd"></i> Mes tontines
                </a>
            </li>
            <li>
                <a href="{{ route('organisateur.membres.index') }}" class="{{ str_starts_with($currentRoute, 'organisateur.membres') ? 'active' : '' }}">
                    <i class="fas fa-users"></i> Mes membres
                </a>
            </li>
        @endif

        @if($user->isMembre())
            <li class="menu-header">Membre</li>
            <li>
                <a href="{{ route('membre.dashboard') }}" class="{{ str_starts_with($currentRoute, 'membre.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie"></i> Tableau de bord
                </a>
            </li>
            <li>
                <a href="{{ route('membre.tontine.show') }}" class="{{ str_starts_with($currentRoute, 'membre.tontine') ? 'active' : '' }}">
                    <i class="fas fa-hand-holding-usd"></i> Ma tontine
                </a>
            </li>
            <li>
                <a href="{{ route('membre.cotisations.index') }}" class="{{ str_starts_with($currentRoute, 'membre.cotisations') ? 'active' : '' }}">
                    <i class="fas fa-money-bill-wave"></i> Mes cotisations
                </a>
            </li>
        @endif

        <li class="menu-header">Compte</li>
        <li>
            <a href="{{ route('profile.edit') }}" class="{{ str_starts_with($currentRoute, 'profile.edit') ? 'active' : '' }}">
                <i class="fas fa-user"></i> Mon profil
            </a>
        </li>
    </ul>

    <div class="sidebar-footer">
        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt"></i> Déconnexion
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>
</nav>
