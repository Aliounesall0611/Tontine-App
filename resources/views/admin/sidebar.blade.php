<div class="sidebar app-sidebar app-sidebar-primary border-right col-md-3 col-lg-2 p-0 shadow">
  <div
    class="offcanvas-md offcanvas-end"
    tabindex="-1"
    id="sidebarMenu"
    aria-labelledby="sidebarMenuLabel"
  >
    <div class="offcanvas-header">
      <h5 class="offcanvas-title fw-semibold" id="sidebarMenuLabel">
        UADB Tontine
      </h5>
      <button
        type="button"
        class="btn-close btn-close-white"
        data-bs-dismiss="offcanvas"
        data-bs-target="#sidebarMenu"
        aria-label="Close"
      ></button>
    </div>

    <div class="offcanvas-body d-md-flex flex-column p-0 pt-lg-3 overflow-y-auto">

      @php
          use Illuminate\Support\Facades\Auth;
          $admin = Auth::user();
      @endphp

      {{-- Bloc avatar + infos administrateur connecté --}}
      <div class="px-3 mb-3">
        <div class="d-flex align-items-center gap-3 pb-3 border-bottom border-light-subtle">
          <a
            href="{{ route('profile.edit') }}"
            class="rounded-circle overflow-hidden bg-light d-flex align-items-center justify-content-center"
            style="width: 90px; height: 90px; text-decoration: none;"
          >
            <img
              src="{{ asset('avatar1.png') }}"
              alt="Avatar administrateur"
              class="img-fluid"
            >
          </a>

          <div>
            <a href="{{ route('profile.edit') }}" class="text-decoration-none">
              <div class="fw-semibold">
                {{ $admin?->nom ?? $admin?->name ?? 'Admin' }} {{ $admin?->prenom ?? '' }}
              </div>
              <div class="text-muted small">Espace administrateur</div>
            </a>
          </div>
        </div>
      </div>

      {{-- MENU PRINCIPAL --}}
      <ul class="nav flex-column mb-2">
        <li class="nav-item">
          <a
            class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('dashboard') ? 'active' : '' }}"
            href="{{ route('dashboard') }}"
          >
            <svg class="bi" aria-hidden="true">
              <use xlink:href="#house-fill"></use>
            </svg>
            <span>Tableau de bord</span>
          </a>
        </li>
      </ul>

      {{-- GESTION TONTINES & PARTICIPANTS --}}
      <ul class="nav flex-column mb-2" id="sidebar-accordion">

        {{-- Tontines + sous-menus --}}
        <li class="nav-item">
          <button
            class="nav-link nav-link-toggle d-flex align-items-center justify-content-between w-100 border-0 bg-transparent px-3"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#submenu-tontines"
            aria-expanded="{{ request()->routeIs('tontines.*') ? 'true' : 'false' }}"
            aria-controls="submenu-tontines"
          >
            <span class="d-flex align-items-center gap-2">
              <i class="bi bi-piggy-bank"></i>
              <span>Tontines</span>
            </span>

            <span class="chevron">
              <i class="bi bi-chevron-down"></i>
            </span>
          </button>

          <div
            id="submenu-tontines"
            class="collapse {{ request()->routeIs('tontines.*') ? 'show' : '' }}"
            data-bs-parent="#sidebar-accordion"
          >
            <ul class="nav flex-column ms-3 mb-2">
              <li class="nav-item">
                <a
                  class="nav-link d-flex align-items-center gap-2 py-1 {{ request()->routeIs('tontines.index') ? 'active' : '' }}"
                  href="{{ route('tontines.index') }}"
                >
                  <i class="bi bi-list-ul"></i>
                  <span>Liste des tontines</span>
                </a>
              </li>
              <li class="nav-item">
                <a
                  class="nav-link d-flex align-items-center gap-2 py-1 {{ request()->routeIs('tontines.create') ? 'active' : '' }}"
                  href="{{ route('tontines.create') }}"
                >
                  <i class="bi bi-plus-circle"></i>
                  <span>Ajouter une tontine</span>
                </a>
              </li>
            </ul>
          </div>
        </li>

        {{-- Organisateurs + sous-menus --}}
        <li class="nav-item">
          <button
            class="nav-link nav-link-toggle d-flex align-items-center justify-content-between w-100 border-0 bg-transparent px-3"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#submenu-organisateurs"
            aria-expanded="{{ request()->routeIs('organisateurs.*') ? 'true' : 'false' }}"
            aria-controls="submenu-organisateurs"
          >
            <span class="d-flex align-items-center gap-2">
              <i class="bi bi-people-fill"></i>
              <span>Organisateurs</span>
            </span>
            <span class="chevron">
              <i class="bi bi-chevron-down"></i>
            </span>
          </button>

          <div
            id="submenu-organisateurs"
            class="collapse {{ request()->routeIs('organisateurs.*') ? 'show' : '' }}"
            data-bs-parent="#sidebar-accordion"
          >
            <ul class="nav flex-column ms-3 mb-2">
              <li class="nav-item">
                <a
                  class="nav-link d-flex align-items-center gap-2 py-1 {{ request()->routeIs('organisateurs.index') ? 'active' : '' }}"
                  href="{{ route('organisateurs.index') }}"
                >
                  <i class="bi bi-list-check"></i>
                  <span>Liste des organisateurs</span>
                </a>
              </li>
              <li class="nav-item">
                <a
                  class="nav-link d-flex align-items-center gap-2 py-1 {{ request()->routeIs('organisateurs.create') ? 'active' : '' }}"
                  href="{{ route('organisateurs.create') }}"
                >
                  <i class="bi bi-person-plus"></i>
                  <span>Ajouter un organisateur</span>
                </a>
              </li>
            </ul>
          </div>
        </li>

        {{-- Membres + sous-menus --}}
        <li class="nav-item">
          <button
            class="nav-link nav-link-toggle d-flex align-items-center justify-content-between w-100 border-0 bg-transparent px-3"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#submenu-membres"
            aria-expanded="{{ request()->routeIs('membres.*') ? 'true' : 'false' }}"
            aria-controls="submenu-membres"
          >
            <span class="d-flex align-items-center gap-2">
              <i class="bi bi-person-lines-fill"></i>
              <span>Membres</span>
            </span>
            <span class="chevron">
              <i class="bi bi-chevron-down"></i>
            </span>
          </button>

          <div
            id="submenu-membres"
            class="collapse {{ request()->routeIs('membres.*') ? 'show' : '' }}"
            data-bs-parent="#sidebar-accordion"
          >
            <ul class="nav flex-column ms-3 mb-2">
              <li class="nav-item">
                <a
                  class="nav-link d-flex align-items-center gap-2 py-1 {{ request()->routeIs('membres.index') ? 'active' : '' }}"
                  href="{{ route('membres.index') }}"
                >
                  <i class="bi bi-people"></i>
                  <span>Liste des membres</span>
                </a>
              </li>
              <li class="nav-item">
                <a
                  class="nav-link d-flex align-items-center gap-2 py-1 {{ request()->routeIs('membres.create') ? 'active' : '' }}"
                  href="{{ route('membres.create') }}"
                >
                  <i class="bi bi-person-plus"></i>
                  <span>Ajouter un membre</span>
                </a>
              </li>
            </ul>
          </div>
        </li>
      </ul>

      {{-- TOURS & COTISATIONS --}}
      <ul class="nav flex-column mb-3" id="sidebar-accordion-2">
        {{-- Cotisations + sous-menus --}}
        <li class="nav-item">
          <button
            class="nav-link nav-link-toggle d-flex align-items-center justify-content-between w-100 border-0 bg-transparent px-3"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#submenu-cotisations"
            aria-expanded="{{ request()->routeIs('cotisations.*') ? 'true' : 'false' }}"
            aria-controls="submenu-cotisations"
          >
            <span class="d-flex align-items-center gap-2">
              <i class="bi bi-wallet2"></i>
              <span>Cotisations</span>
            </span>
            <span class="chevron">
              <i class="bi bi-chevron-down"></i>
            </span>
          </button>

          <div
            id="submenu-cotisations"
            class="collapse {{ request()->routeIs('cotisations.*') ? 'show' : '' }}"
            data-bs-parent="#sidebar-accordion-2"
          >
            <ul class="nav flex-column ms-3 mb-2">
              <li class="nav-item">
                <a
                  class="nav-link d-flex align-items-center gap-2 py-1 {{ request()->routeIs('cotisations.index') ? 'active' : '' }}"
                  href="{{ route('cotisations.index') }}"
                >
                  <i class="bi bi-list-ul"></i>
                  <span>Liste des cotisations</span>
                </a>
              </li>
              <li class="nav-item">
                <a
                  class="nav-link d-flex align-items-center gap-2 py-1 {{ request()->routeIs('cotisations.create') ? 'active' : '' }}"
                  href="{{ route('cotisations.create') }}"
                >
                  <i class="bi bi-plus-circle"></i>
                  <span>Ajouter une cotisation</span>
                </a>
              </li>
            </ul>
          </div>
        </li>

        {{-- Tours + sous-menus --}}
        <li class="nav-item">
          <button
            class="nav-link nav-link-toggle d-flex align-items-center justify-content-between w-100 border-0 bg-transparent px-3"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#submenu-tours"
            aria-expanded="{{ request()->routeIs('tours.*') ? 'true' : 'false' }}"
            aria-controls="submenu-tours"
          >
            <span class="d-flex align-items-center gap-2">
              <i class="bi bi-graph-up"></i>
              <span>Tours</span>
            </span>
            <span class="chevron">
              <i class="bi bi-chevron-down"></i>
            </span>
          </button>

          <div
            id="submenu-tours"
            class="collapse {{ request()->routeIs('tours.*') ? 'show' : '' }}"
            data-bs-parent="#sidebar-accordion-2"
          >
            <ul class="nav flex-column ms-3 mb-2">
              <li class="nav-item">
                <a
                  class="nav-link d-flex align-items-center gap-2 py-1 {{ request()->routeIs('tours.index') ? 'active' : '' }}"
                  href="{{ route('tours.index') }}"
                >
                  <i class="bi bi-list-stars"></i>
                  <span>Liste des tours</span>
                </a>
              </li>
              <li class="nav-item">
                <a
                  class="nav-link d-flex align-items-center gap-2 py-1 {{ request()->routeIs('tours.create') ? 'active' : '' }}"
                  href="{{ route('tours.create') }}"
                >
                  <i class="bi bi-plus-circle"></i>
                  <span>Ajouter un tour</span>
                </a>
              </li>
            </ul>
          </div>
        </li>
      </ul>

      <hr class="my-3">

      {{-- COMPTE & DÉCONNEXION --}}
      <ul class="nav flex-column mb-auto">
        <li class="nav-item">
          <a
            class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('profile.edit') ? 'active' : '' }}"
            href="{{ route('profile.edit') }}"
          >
            <svg class="bi" aria-hidden="true">
              <use xlink:href="#gear-wide-connected"></use>
            </svg>
            <span>Mon compte</span>
          </a>
        </li>

        <li class="nav-item">
          <form action="{{ route('logout') }}" method="POST" class="mt-1">
            @csrf
            <button
              type="submit"
              class="nav-link d-flex align-items-center gap-2 btn btn-link p-0 text-start text-danger"
            >
              <svg class="bi" aria-hidden="true">
                <use xlink:href="#door-closed"></use>
              </svg>
              <span>Déconnexion</span>
            </button>
          </form>
        </li>
      </ul>
    </div>
  </div>
</div>
