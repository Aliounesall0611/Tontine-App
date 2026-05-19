<!doctype html>
<html lang="en" data-bs-theme="auto">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="Gestion de tontine UADB - interface administrative" />
    <meta name="author" content="UADB Tontine" />

    {{-- Titre de la page : section "titre" définie dans les vues enfants,
       sinon "UADB Tontine" par défaut. [web:362][web:455] --}}
    <title>@yield('titre', 'UADB Tontine') | Administration</title>

    {{-- CSS Bootstrap compilé en local (via asset()) --}}
    <link href="{{ asset('dist/css/bootstrap.min.css') }}" rel="stylesheet" />
    {{-- CSS spécifique pour le dashboard (mise en page, sidebar, etc.) --}}
    <link href="{{ asset('dist/css/dashboard.css') }}" rel="stylesheet" />

    {{-- Bootstrap Icons (pour les icônes bi-*) --}}
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
    >

    {{-- Styles additionnels pour l’interface admin --}}
    <style>
      body { background-color: #f4f6fb; }
      .page-heading { padding-top: 1rem; padding-bottom: 1rem; }
      .card.shadow-sm { box-shadow: 0 1px 20px rgba(0, 0, 0, 0.05); }
      .table thead { background-color: #f1f3f5; }
      .nav-link.active { background-color: rgba(13, 110, 253, .08); border-radius: .5rem; }
      .sidebar { min-height: 100vh; }
      .navbar-brand { letter-spacing: 0.02em; }
    </style>
  </head>
  <body class="bg-light">
    {{-- Symboles SVG réutilisables (icônes) pour le toggle de thème et le dashboard --}}
    <svg xmlns="http://www.w3.org/2000/svg" class="d-none">
      {{-- ... tous les <symbol> pour check2, circle-half, sun, moon, etc. ... --}}
    </svg>

    {{-- Bouton flottant pour changer le thème (clair/sombre/auto) --}}
    <div class="dropdown position-fixed bottom-0 end-0 mb-3 me-3 bd-mode-toggle">
      <button
        class="btn btn-bd-primary py-2 dropdown-toggle d-flex align-items-center"
        id="bd-theme"
        type="button"
        aria-expanded="false"
        data-bs-toggle="dropdown"
        aria-label="Toggle theme (auto)"
      >
        <svg class="bi my-1 theme-icon-active" aria-hidden="true">
          <use href="#circle-half"></use>
        </svg>
        <span class="visually-hidden" id="bd-theme-text">Toggle theme</span>
      </button>
      <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="bd-theme-text">
        {{-- Boutons Light / Dark / Auto --}}
        {{-- ... --}}
      </ul>
    </div>

    {{-- Autres symboles SVG utilisés dans la navbar / sidebar / cards --}}
    <svg xmlns="http://www.w3.org/2000/svg" class="d-none">
      {{-- calendar3, cart, chevron-right, people, house-fill, etc. --}}
    </svg>

    {{-- Inclusion de la barre de navigation principale de l’admin --}}
    @include('admin.navbar')

    <div class="container-fluid">
      <div class="row">
        {{-- Inclusion de la sidebar (menu de gauche) --}}
        @include('admin.sidebar')

        {{-- Zone centrale où chaque vue enfant va injecter son contenu avec @section('contenu') --}}
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
          @yield('contenu')
        </main>
      </div>
    </div>

    {{-- JS Bootstrap (bundle) --}}
    <script src="{{ asset('dist/js/bootstrap.bundle.min.js') }}"></script>

    {{-- Slot pour du JS spécifique à certaines pages (graphes, scripts de formulaire, etc.) --}}
    @yield('extra-js')

    {{-- Script JS global du dashboard (navigation, thème, etc.) --}}
    <script src="{{ asset('dist/js/dashboard.js') }}"></script>
  </body>
</html>
