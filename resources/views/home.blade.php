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
</head>
<body class="bg-light" style="background: url('tontine.jpg') no-repeat center center fixed;
    background-size: cover;">

    <div class="info-section text-center py-4">
        <h2>Pourquoi choisir notre plateforme ?</h2>
        <p>Gérez vos tontines en toute sécurité, avec des transactions transparentes et un suivi en temps réel.</p>
    </div>

    <div class="stats text-center mb-4 ">
        <p style="color: black;">
            <i class="fas fa-users"></i>
            Déjà <strong>{{ $usersCount ?? '500+' }}</strong> utilisateurs inscrits !
        </p>
        <p style="color: black;">
            <i class="fas fa-handshake"></i>
            <strong>{{ $tontinesCount ?? '150+' }}</strong> tontines créées.
        </p>
    </div>

    <div class="overlay text-center">
        <h1>Bienvenue sur UADB Tontine</h1>
        <p>Gérez vos tontines en toute simplicité et sécurité avec notre plateforme.</p>

        @if (Route::has('login'))
            @auth
                {{-- Si l'utilisateur est connecté, on l’envoie vers le bon espace --}}
                @php
                    $user = Auth::user();
                    $isMembre = isset($user->membre); // adapte selon ta logique
                @endphp

                @if ($isMembre)
                    <a href="{{ route('membre.dashboard') }}" class="btn btn-primary me-2">
                        <i class="fas fa-tachometer-alt"></i> Espace membre
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="btn btn-primary me-2">
                        <i class="fas fa-tachometer-alt"></i> Espace administrateur
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-secondary me-2">Se connecter</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-primary">S'inscrire</a>
                @endif
            @endauth
        @endif

        <br><br>

        <a href="{{ route('tontines.index') }}" class="btn btn-outline-primary">
            <i class="fas fa-piggy-bank"></i> Voir les tontines
        </a>
    </div>

    <blockquote class="quote text-center mt-4 mb-5" style="color:black;">
        "Seul, on va plus vite ; ensemble, on va plus loin." – Proverbe Africain
    </blockquote>

</body>
</html>
