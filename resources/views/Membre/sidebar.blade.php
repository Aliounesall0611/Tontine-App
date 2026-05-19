@php
    use Illuminate\Support\Facades\Auth;
    $user = Auth::user();
    $membre = $user?->membre;
@endphp

<div class="sidebar border border-right col-md-3 col-lg-2 p-0 bg-body-tertiary shadow">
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
  <div class="px-3 mb-3">
    <div class="d-flex align-items-center gap-3 pb-3 border-bottom">

      {{-- Avatar membre cliquable --}}
      <a href="{{ route('membre.profile.edit') }}"
         class="rounded-circle overflow-hidden bg-light d-flex align-items-center justify-content-center"
         style="width: 90px; height: 90px; text-decoration: none;">
        <img
          src="{{ asset('avatar1.png') }}"
          alt="Avatar membre"
          class="img-fluid"
        >
      </a>

      {{-- Nom + libellé espace membre (cliquable aussi) --}}
      <div>
        <a href="{{ route('membre.profile.edit') }}" class="text-decoration-none">
          <div class="fw-semibold">
            {{ $membre?->nom ?? 'Membre' }} {{ $membre?->prenom }}
          </div>
          <div class="text-muted small">Espace membre</div>
        </a>
      </div>

    </div>
  </div>

      {{-- MENU PRINCIPAL MEMBRE --}}
      <ul class="nav flex-column mb-2">
        {{-- Tableau de bord membre --}}
        <li class="nav-item">
          <a
            class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('membre.dashboard') ? 'active fw-semibold' : 'text-primary' }}"
            href="{{ route('membre.dashboard') }}"
          >
            <svg class="bi" aria-hidden="true">
              <use xlink:href="#house-fill"></use>
            </svg>
            <span>Mon tableau de bord</span>
          </a>
        </li>
      </ul>

      {{-- MA TONTINE --}}
<div class="px-3 mt-3 mb-1 text-muted text-uppercase small">
  Ma tontine
</div>

<ul class="nav flex-column mb-2">
  <li class="nav-item">
    @if($membre && $membre->tontine)
      <a
        class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('membre.tontine.show') ? 'active fw-semibold' : 'text-primary' }}"
        href="{{ route('membre.tontine.show', $membre->tontine->id) }}"
      >
         <i class="bi bi-piggy-bank me-1"></i>
        <span>Détails de la tontine</span>
      </a>
    @else
      <span class="nav-link d-flex align-items-center gap-2 text-muted">
        <svg class="bi" aria-hidden="true">
          <use xlink:href="#cart"></use>
        </svg>
        <span>Aucune tontine</span>
      </span>
    @endif
  </li>
</ul>

      {{-- MES COTISATIONS --}}
<div class="px-3 mt-3 mb-1 text-muted text-uppercase small">
  Mes cotisations
</div>

<ul class="nav flex-column mb-3">
  <li class="nav-item">
    <a
      class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('membre.cotisations.index') ? 'active fw-semibold' : 'text-primary' }}"
      href="{{ route('membre.cotisations.index') }}"
    >
      <i class="bi bi-journal-text"></i>
      <span>Historique</span>
    </a>
  </li>
</ul>

      <hr class="my-3">

      {{-- COMPTE & DÉCONNEXION --}}
      <div class="px-3 mb-1 text-muted text-uppercase small">
        Mon compte
      </div>

      <ul class="nav flex-column mb-auto">
        {{-- Profil / changement mot de passe --}}
        <li class="nav-item">
          <a
            class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('membre.profile.*') ? 'active fw-semibold' : 'text-primary' }}"
            href="{{ route('membre.profile.edit') }}"
          >
            <svg class="bi" aria-hidden="true">
              <use xlink:href="#gear-wide-connected"></use>
            </svg>
            <span>Mes informations</span>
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
