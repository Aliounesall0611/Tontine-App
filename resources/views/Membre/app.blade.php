<!doctype html>
<html lang="fr" data-bs-theme="auto">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="Espace membre UADB Tontine" />

    {{-- Titre dynamique : chaque vue enfant peut définir @section('titre') --}}
    <title>@yield('titre', 'Espace membre') - UADB Tontine</title>

    {{-- CSS Bootstrap + CSS dashboard réutilisé pour l’espace membre --}}
    <link href="{{ asset('dist/css/bootstrap.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('dist/css/dashboard.css') }}" rel="stylesheet" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <style>
      body { background-color: #f8fafc; }
      .card.shadow-sm { box-shadow: 0 1px 20px rgba(0, 0, 0, 0.05); }
      .table thead { background-color: #eef3f8; }
      .nav-link.active { background-color: rgba(13, 110, 253, .1); border-radius: .5rem; }
      .page-title { letter-spacing: 0.02em; }
      .hero-panel { min-height: 180px; }
    </style>
  </head>
  <body class="bg-light">
    {{-- Définition des symboles SVG (icônes) comme dans le layout admin --}}
    <svg xmlns="http://www.w3.org/2000/svg" class="d-none">
      {{-- check2, circle-half, sun, moon, etc. --}}
      {{-- ... --}}
    </svg>

    <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
      <symbol id="person-circle" viewBox="0 0 16 16">
        <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
        <path fill-rule="evenodd"
          d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37
             C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"
        />
      </symbol>
    </svg>

    {{-- Bouton flottant pour changer le thème (clair / sombre / auto) --}}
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
        <li>
          <button
            type="button"
            class="dropdown-item d-flex align-items-center"
            data-bs-theme-value="light"
            aria-pressed="false"
          >
            <svg class="bi me-2 opacity-50" aria-hidden="true">
              <use href="#sun-fill"></use>
            </svg>
            Light
            <svg class="bi ms-auto d-none" aria-hidden="true">
              <use href="#check2"></use>
            </svg>
          </button>
        </li>
        <li>
          <button
            type="button"
            class="dropdown-item d-flex align-items-center"
            data-bs-theme-value="dark"
            aria-pressed="false"
          >
            <svg class="bi me-2 opacity-50" aria-hidden="true">
              <use href="#moon-stars-fill"></use>
            </svg>
            Dark
            <svg class="bi ms-auto d-none" aria-hidden="true">
              <use href="#check2"></use>
            </svg>
          </button>
        </li>
        <li>
          <button
            type="button"
            class="dropdown-item d-flex align-items-center active"
            data-bs-theme-value="auto"
            aria-pressed="true"
          >
            <svg class="bi me-2 opacity-50" aria-hidden="true">
              <use href="#circle-half"></use>
            </svg>
            Auto
            <svg class="bi ms-auto d-none" aria-hidden="true">
              <use href="#check2"></use>
            </svg>
          </button>
        </li>
      </ul>
    </div>

    {{-- Autres symboles SVG réutilisés (calendar, cart, house, people, etc.) --}}
    <svg xmlns="http://www.w3.org/2000/svg" class="d-none">
      {{-- calendar3, cart, chevron-right, door-closed, file-earmark, people, plus-circle, puzzle, search, ... --}}
      {{-- ... --}}
    </svg>

    {{-- Navbar spécifique à l’espace membre --}}
    @include('Membre.navbar')

    <div class="container-fluid">
      <div class="row">
        {{-- Sidebar spécifique membre --}}
        @include('Membre.sidebar')

        {{-- Zone de contenu où chaque vue membre injecte @section('contenu') --}}
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
          @yield('contenu')
        </main>
      </div>
    </div>

    {{-- JS Bootstrap --}}
    <script src="{{ asset('dist/js/bootstrap.bundle.min.js') }}"></script>

    {{-- Slot pour du JS spécifique à certaines pages membres --}}
    @yield('extra-js')

    {{-- Script dashboard générique (peut gérer par exemple le toggle de thème, etc.) --}}
    <script src="{{ asset('dist/js/dashboard.js') }}"></script>
  </body>
</html>
