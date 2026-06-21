<div class="sidebar">
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}">
            <i class="fas fa-hand-holding-usd"></i>
            <span>UADB Tontine</span>
        </a>
    </div>

    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               href="{{ route('admin.dashboard') }}">
                <i class="fas fa-chart-pie"></i> Tableau de bord
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.organisateurs*') ? 'active' : '' }}"
               href="{{ route('admin.organisateurs.index') }}">
                <i class="fas fa-users-cog"></i> Organisateurs
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.membres*') ? 'active' : '' }}"
               href="{{ route('admin.membres.index') }}">
                <i class="fas fa-users"></i> Membres
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.tontines*') ? 'active' : '' }}"
               href="{{ route('admin.tontines.index') }}">
                <i class="fas fa-hand-holding-usd"></i> Tontines
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('profile.edit*') ? 'active' : '' }}"
               href="{{ route('profile.edit') }}">
                <i class="fas fa-user"></i> Mon profil
            </a>
        </li>
        <li class="nav-item">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-link text-danger">
                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                </button>
            </form>
        </li>
    </ul>
</div>
