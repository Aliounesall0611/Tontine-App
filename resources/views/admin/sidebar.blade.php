<div class="sidebar app-sidebar border border-right col-md-3 col-lg-2 p-0 bg-body-tertiary">
  <div
    class="offcanvas-md offcanvas-end bg-body-tertiary"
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
        class="btn-close"
        data-bs-dismiss="offcanvas"
        data-bs-target="#sidebarMenu"
        aria-label="Close"
      ></button>
    </div>

    <div class="offcanvas-body d-md-flex flex-column p-0 pt-lg-3 overflow-y-auto">

        {{-- Icone Avatar --}}
        @php
          use Illuminate\Support\Facades\Auth;
          $admin = Auth::user();
      @endphp

      {{-- AVATAR + NOM ADMIN --}}
      <div class="px-3 mb-3">
        <div class="d-flex align-items-center gap-3 pb-3 border-bottom">
          <div class="avatar-circle bg-light d-flex align-items-center justify-content-center" style="width: 90px;height:90px;">
            <img
              src="{{ asset('avatar1.png') }}"
              alt="Avatar administrateur"
              style="width: 100%; height:100%; object-fit: cover; display: block;"
            >
          </div>
          <div>
            <div class="fw-semibold">
              {{ $admin?->nom ?? $admin?->name ?? 'Admin' }} {{ $admin?->prenom ?? '' }}
            </div>
            <div class="text-muted small">Espace administrateur</div>
          </div>
        </div>
      </div>


      {{-- MENU PRINCIPAL --}}
      <ul class="nav flex-column mb-2">
        {{-- Tableau de bord --}}
        <li class="nav-item">
          <a
            class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('dashboard') ? 'active fw-semibold' : 'text-primary' }}"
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
      <div class="app-sidebar-section-title">
        Gestion tontines & participants
      </div>

      <ul class="nav flex-column mb-2">
        {{-- Tontines --}}
        <li class="nav-item">
          <a
            class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('tontines.*') ? 'active fw-semibold' : 'text-primary' }}"
            href="{{ route('tontines.index') }}"
          >
            <svg class="bi" aria-hidden="true">
              <use xlink:href="#cart"></use>
            </svg>
            <span>Tontines</span>
          </a>
        </li>

        {{-- Organisateurs --}}
        <li class="nav-item">
          <a
            class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('organisateurs.*') ? 'active fw-semibold' : 'text-primary' }}"
            href="{{ route('organisateurs.index') }}"
          >
            <svg class="bi" aria-hidden="true">
              <use xlink:href="#people"></use>
            </svg>
            <span>Organisateurs</span>
          </a>
        </li>

        {{-- Ajouter un organisateur --}}
        <li class="nav-item">
          <a
            class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('organisateurs.create') ? 'active fw-semibold' : 'text-primary' }}"
            href="{{ route('organisateurs.create') }}"
          >
            <svg class="bi" aria-hidden="true">
              <use xlink:href="#plus-circle"></use>
            </svg>
            <span>Nouvel organisateur</span>
          </a>
        </li>

        {{-- Membres (liste) --}}
        <li class="nav-item">
          <a
            class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('membres.*') ? 'active fw-semibold' : 'text-primary' }}"
            href="{{ route('membres.index') }}"
          >
            <svg class="bi" aria-hidden="true">
              <use xlink:href="#person-lines-fill"></use>
            </svg>
            <span>Membres</span>
          </a>
        </li>

        {{-- Ajouter un membre --}}
        <li class="nav-item">
          <a
            class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('membres.create') ? 'active fw-semibold' : 'text-primary' }}"
            href="{{ route('membres.create') }}"
          >
            <svg class="bi" aria-hidden="true">
              <use xlink:href="#person-plus"></use>
            </svg>
            <span>Nouveau membre</span>
          </a>
        </li>
      </ul>

      {{-- TOURS & COTISATIONS --}}
      <div class="app-sidebar-section-title">
        Tours & cotisations
      </div>

      <ul class="nav flex-column mb-3">
        {{-- Cotisations --}}
        <li class="nav-item">
          <a
            class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('cotisations.*') ? 'active fw-semibold' : 'text-primary' }}"
            href="{{ route('cotisations.index') }}"
          >
            <svg class="bi" aria-hidden="true">
              <use xlink:href="#wallet2"></use>
            </svg>
            <span>Cotisations</span>
          </a>
        </li>

        {{-- Gestion des tours --}}
        <li class="nav-item">
          <a
            class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('tours.*') ? 'active fw-semibold' : 'text-primary' }}"
            href="{{ route('tours.index') }}"
          >
            <svg class="bi" aria-hidden="true">
              <use xlink:href="#graph-up"></use>
            </svg>
            <span>Gestion des tours</span>
          </a>
        </li>
      </ul>

      <hr class="my-3">

      {{-- COMPTE & DÉCONNEXION --}}
      <div class="app-sidebar-section-title">
        Compte
      </div>

      <ul class="nav flex-column mb-auto">
        {{-- Mon compte --}}
        <li class="nav-item">
          <a
            class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('profile.edit') ? 'active fw-semibold' : 'text-primary' }}"
            href="{{ route('profile.edit') }}"
          >
            <svg class="bi" aria-hidden="true">
              <use xlink:href="#gear-wide-connected"></use>
            </svg>
            <span>Mon compte</span>
          </a>
        </li>

        {{-- Déconnexion --}}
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
