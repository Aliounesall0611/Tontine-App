<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UADB Tontine - Accueil</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles Laravel (Vite) -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <!-- Ton CSS custom -->
    <link rel="stylesheet" href="{{ asset('dist/css/style.css') }}">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: url('tontine.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            font-family: 'Instrument Sans', sans-serif;
            padding: 20px;
        }

        /* Conteneur principal */
        .main-container {
            max-width: 900px;
            margin: 0 auto;
        }

        /* ============================================ */
        /* SECTION 1 : Pourquoi choisir notre plateforme */
        /* ============================================ */
        .info-section {
            background: rgba(255, 255, 255, 0.95);
            padding: 35px 30px;
            margin: 0 auto 20px;
            max-width: 800px;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.2);
            text-align: center;
            border-left: 5px solid #3498db;
        }

        .info-section h2 {
            color: #2c3e50;
            font-weight: 700;
            font-size: 1.8rem;
            margin-bottom: 12px;
        }

        .info-section h2 i {
            color: #f1c40f;
            margin-right: 10px;
        }

        .info-section p {
            color: #2c3e50;
            font-size: 1.1rem;
            line-height: 1.6;
            font-weight: 500;
        }

        .info-section p i {
            color: #3498db;
            margin-right: 8px;
        }

        /* ============================================ */
        /* SECTION 2 : STATISTIQUES                     */
        /* ============================================ */
        .stats {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            padding: 25px 30px;
            max-width: 600px;
            margin: 0 auto 30px;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.3);
            text-align: center;
        }

        .stats p {
            margin: 10px 0;
            font-size: 1.2rem;
            font-weight: 500;
            color: #ffffff;
        }

        .stats i {
            color: #f1c40f;
            margin-right: 12px;
            font-size: 1.4rem;
        }

        .stats strong {
            color: #f1c40f;
            font-weight: 700;
            font-size: 1.4rem;
        }

        /* ============================================ */
        /* SECTION 3 : OVERLAY PRINCIPAL                */
        /* ============================================ */
        .overlay {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 50px 40px;
            max-width: 700px;
            margin: 0 auto 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.25);
            text-align: center;
        }

        .overlay h1 {
            color: #2c3e50;
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .overlay h1 span {
            color: #3498db;
        }

        .overlay .subtitle {
            color: #555;
            font-size: 1.1rem;
            margin-bottom: 30px;
        }

        .btn {
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: #3498db;
            border: 2px solid #3498db;
            color: #fff;
        }

        .btn-primary:hover {
            background: #2980b9;
            border-color: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.3);
            color: #fff;
        }

        .btn-secondary {
            background: #6c757d;
            border: 2px solid #6c757d;
            color: #fff;
        }

        .btn-secondary:hover {
            background: #5a6268;
            border-color: #5a6268;
            transform: translateY(-2px);
            color: #fff;
        }

        .btn-outline-primary {
            background: transparent;
            border: 2px solid #3498db;
            color: #3498db;
        }

        .btn-outline-primary:hover {
            background: #3498db;
            color: #fff;
            transform: translateY(-2px);
        }

        .btn-group-custom {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            justify-content: center;
            margin: 10px 0;
        }

        /* ============================================ */
        /* SECTION 4 : CITATION                         */
        /* ============================================ */
        .quote {
            font-size: 1.1rem;
            font-style: italic;
            color: #fff !important;
            text-shadow: 0 2px 4px rgba(0,0,0,0.5);
            background: rgba(0,0,0,0.4);
            padding: 15px 30px;
            border-radius: 50px;
            display: inline-block;
            margin: 0 auto 30px;
            text-align: center;
        }

        .text-center {
            text-align: center;
        }

        .mt-3 { margin-top: 15px; }
        .mb-4 { margin-bottom: 20px; }
        .py-4 { padding-top: 20px; padding-bottom: 20px; }
        .me-2 { margin-right: 10px; }

        /* ============================================ */
        /* RESPONSIVE                                   */
        /* ============================================ */
        @media (max-width: 576px) {
            body {
                padding: 10px;
            }
            .overlay {
                padding: 30px 20px;
                margin: 0 10px 20px;
            }
            .overlay h1 {
                font-size: 1.8rem;
            }
            .info-section {
                margin: 0 10px 20px;
                padding: 20px 15px;
            }
            .info-section h2 {
                font-size: 1.3rem;
            }
            .stats {
                margin: 0 10px 20px;
                padding: 20px 15px;
            }
            .stats p {
                font-size: 1rem;
            }
            .stats strong {
                font-size: 1.2rem;
            }
            .btn {
                padding: 10px 20px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>

<div class="main-container">

    <!-- ============================================ -->
    <!-- SECTION 1 : Pourquoi choisir notre plateforme -->
    <!-- ============================================ -->
    <div class="info-section">
        <h2>
            <i class="fas fa-star"></i>
            Pourquoi choisir notre plateforme ?
        </h2>
        <p>
            <i class="fas fa-shield-alt"></i>
            Gérez vos tontines en toute sécurité, avec des transactions transparentes et un suivi en temps réel.
        </p>
    </div>

    <!-- ============================================ -->
    <!-- SECTION 2 : STATISTIQUES                      -->
    <!-- ============================================ -->
    <div class="stats">
        <p>
            <i class="fas fa-users"></i>
            Déjà <strong>{{ $usersCount ?? 0 }}</strong> utilisateurs inscrits !
        </p>
        <p>
            <i class="fas fa-handshake"></i>
            <strong>{{ $tontinesCount ?? 0 }}</strong> tontines créées.
        </p>
    </div>

    <!-- ============================================ -->
    <!-- SECTION 3 : OVERLAY PRINCIPAL                -->
    <!-- ============================================ -->
    <div class="overlay">
        <h1>Bienvenue sur <span>UADB Tontine</span></h1>
        <p class="subtitle">Gérez vos tontines en toute simplicité et sécurité avec notre plateforme.</p>

        @if (Route::has('login'))
            @auth
                <div class="btn-group-custom">
                    @php
                        $user = Auth::user();
                    @endphp

                    @if($user->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
                            <i class="fas fa-tachometer-alt"></i> Tableau de bord
                        </a>
                    @elseif($user->isOrganisateur())
                        <a href="{{ route('organisateur.dashboard') }}" class="btn btn-primary">
                            <i class="fas fa-tachometer-alt"></i> Tableau de bord
                        </a>
                        <a href="{{ route('organisateur.tontines.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-piggy-bank"></i> Mes tontines
                        </a>
                    @elseif($user->isMembre())
                        <a href="{{ route('membre.dashboard') }}" class="btn btn-primary">
                            <i class="fas fa-tachometer-alt"></i> Mon espace
                        </a>
                        <a href="{{ route('membre.tontine.show') }}" class="btn btn-outline-primary">
                            <i class="fas fa-piggy-bank"></i> Ma tontine
                        </a>
                    @endif

                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-secondary">
                            <i class="fas fa-sign-out-alt"></i> Déconnexion
                        </button>
                    </form>
                </div>
            @else
                <div class="btn-group-custom">
                    <a href="{{ route('login') }}" class="btn btn-secondary">
                        <i class="fas fa-sign-in-alt"></i> Se connecter
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary">
                            <i class="fas fa-user-plus"></i> S'inscrire
                        </a>
                    @endif
                </div>
            @endauth
        @endif
    </div>

    <!-- ============================================ -->
    <!-- SECTION 4 : CITATION                         -->
    <!-- ============================================ -->
    <div class="text-center">
        <blockquote class="quote">
            "Seul, on va plus vite ; ensemble, on va plus loin." – Proverbe Africain
        </blockquote>
    </div>

</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
