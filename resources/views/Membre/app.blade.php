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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
      body { background-color: #f8fafc; }
      .card.shadow-sm { box-shadow: 0 1px 20px rgba(0, 0, 0, 0.05); }
      .table thead { background-color: #eef3f8; }
      .nav-link.active { background-color: rgba(13, 110, 253, .1); border-radius: .5rem; }
      .page-title { letter-spacing: 0.02em; }
      .hero-panel { min-height: 180px; }

      /* Styles pour les cartes gradient */
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.bg-gradient-success {
    background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
}

.bg-gradient-info {
    background: linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%);
}

.bg-gradient-warning {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

/* Effet de hover sur les cartes */
.card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

/* Animation des badges */
.badge {
    transition: all 0.3s ease;
}

/* Style des icônes dans les listes */
.list-group-item {
    transition: background-color 0.2s ease;
}

.list-group-item:hover {
    background-color: rgba(0, 123, 255, 0.05);
}

/* Amélioration du tableau */
.table-hover tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.05);
}

/* Effet de survol des cartes */
.card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.12) !important;
}

/* Cercles d'icônes */
.bg-opacity-10 {
    --bs-bg-opacity: 0.1;
}

.rounded-circle {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 55px;
    height: 55px;
}

/* Progress bars personnalisées */
.progress {
    border-radius: 10px;
    background-color: rgba(0, 0, 0, 0.05);
}

/* Badges animés */
.badge {
    padding: 0.5rem 0.75rem;
    font-weight: 500;
}

/* Table hover amélioré */
.table-hover tbody tr {
    transition: background-color 0.2s ease;
}

.table-hover tbody tr:hover {
    background-color: rgba(13, 110, 253, 0.04);
}

/* Animations de chargement */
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

.card:nth-child(2) {
    animation-delay: 0.1s;
}
.card:nth-child(3) {
    animation-delay: 0.2s;
}
.card:nth-child(4) {
    animation-delay: 0.3s;
}

/* Animation des cartes de statistiques */
.card.border-0.shadow-sm {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card.border-0.shadow-sm:hover {
    transform: translateY(-3px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1) !important;
}

/* Badge personnalisé */
.bg-opacity-10 {
    --bs-bg-opacity: 0.1;
}

/* Style des filtres */
.input-group-text {
    background-color: white;
}

.form-control:focus, .form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}

/* Animation des lignes du tableau */
.table-hover tbody tr {
    transition: background-color 0.2s ease;
}

.table-hover tbody tr:hover {
    background-color: rgba(13, 110, 253, 0.04);
}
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
