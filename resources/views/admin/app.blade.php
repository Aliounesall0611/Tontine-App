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

    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Ou pour Font Awesome 5 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    {{-- Styles additionnels pour l’interface admin --}}
    <style>
      body { background-color: #f4f6fb; }
      .page-heading { padding-top: 1rem; padding-bottom: 1rem; }
      .card.shadow-sm { box-shadow: 0 1px 20px rgba(0, 0, 0, 0.05); }
      .table thead { background-color: #f1f3f5; }
      .nav-link.active { background-color: rgba(13, 110, 253, .08); border-radius: .5rem; }
      .sidebar { min-height: 100vh; }
      .navbar-brand { letter-spacing: 0.02em; }

      /* Animation des cartes */
.card.border-0.shadow-sm {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card.border-0.shadow-sm:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, 0.12) !important;
}

/* Cercles d'icônes */
.rounded-circle {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 55px;
    height: 55px;
}

.bg-opacity-10 {
    --bs-bg-opacity: 0.1;
}

/* Progress bars */
.progress {
    border-radius: 10px;
    background-color: rgba(0, 0, 0, 0.05);
}

/* Table hover */
.table-hover tbody tr {
    transition: background-color 0.2s ease;
}

.table-hover tbody tr:hover {
    background-color: rgba(13, 110, 253, 0.04);
}

/* Badges personnalisés */
.badge.bg-primary.bg-opacity-10 {
    background-color: rgba(13, 110, 253, 0.1) !important;
    color: #0d6efd !important;
}

.badge.bg-success.bg-opacity-10 {
    background-color: rgba(25, 135, 84, 0.1) !important;
    color: #198754 !important;
}

.badge.bg-info.bg-opacity-10 {
    background-color: rgba(13, 202, 240, 0.1) !important;
    color: #0dcaf0 !important;
}

.badge.bg-warning.bg-opacity-10 {
    background-color: rgba(255, 193, 7, 0.1) !important;
    color: #ffc107 !important;
}

/* Animation d'entrée */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.card {
    animation: fadeInUp 0.5s ease;
}

/* Section actions rapides */
.bg-primary.bg-opacity-10 {
    background-color: rgba(13, 110, 253, 0.08) !important;
}
    </style>
  </head>
  <body class="bg-light">
    {{-- Symboles SVG réutilisables (icônes) pour le toggle de thème et le dashboard --}}
    <svg xmlns="http://www.w3.org/2000/svg" class="d-none">
      {{-- ... tous les <symbol> pour check2, circle-half, sun, moon, etc. ... --}}
    </svg>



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
