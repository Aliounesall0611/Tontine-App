<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8" />
    <title>Inscription - UADB Tontine</title>

    {{-- CSS Bootstrap --}}
    <link href="{{ asset('dist/css/bootstrap.min.css') }}" rel="stylesheet" />
    {{-- Font Awesome pour les icônes du formulaire --}}
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    >
</head>
<body
    style="
        margin:0;
        min-height:100vh;
        display:flex;
        justify-content:center;
        align-items:center;
        background: url('{{ asset('connexion.webp') }}') no-repeat center center fixed;
        background-size: cover;
    "
>
    {{-- Overlay sombre pour lisibilité sur l’image de fond --}}
    <div
        class="w-100 h-100 position-absolute top-0 start-0"
        style="background: rgba(0,0,0,0.4); z-index: 1;"
    ></div>

    <div class="container position-relative" style="z-index: 2;">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">

                {{-- Logo / titre de l’app côté inscription --}}
                <div class="text-center mb-4 text-white">
                    <div class="mb-2">
                        <i class="fa-solid fa-user-shield fa-2x"></i>
                    </div>
                    <h1 class="h4 fw-bold mb-1">UADB Tontine</h1>
                </div>

                {{-- Erreurs de validation globales --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $erreur)
                                <li>{{ $erreur }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Carte avec le formulaire d’inscription --}}
                <div
                    class="card shadow-lg border-0"
                    style="background: rgba(255,255,255,0.95); backdrop-filter: blur(3px);"
                >
                    <div class="card-body p-4">
                        <h2 class="h5 mb-3 text-center">Créer un compte admin</h2>

                        <form method="POST" action="{{ route('register.post') }}">
                            @csrf

                            {{-- Nom complet --}}
                            <div class="mb-3">
                                <label for="name" class="form-label">Nom complet</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fa-regular fa-user"></i>
                                    </span>
                                    <input
                                        type="text"
                                        name="name"
                                        id="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name') }}"
                                        required
                                        autofocus
                                    >
                                </div>
                            </div>

                            {{-- Adresse email --}}
                            <div class="mb-3">
                                <label for="email" class="form-label">Adresse email</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fa-regular fa-envelope"></i>
                                    </span>
                                    <input
                                        type="email"
                                        name="email"
                                        id="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email') }}"
                                        required
                                    >
                                </div>
                            </div>

                            {{-- Mot de passe --}}
                            <div class="mb-3">
                                <label for="password" class="form-label">Mot de passe</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fa-solid fa-lock"></i>
                                    </span>
                                    <input
                                        type="password"
                                        name="password"
                                        id="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        required
                                    >
                                </div>
                            </div>

                            {{-- Confirmation du mot de passe --}}
                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">
                                    Confirmer le mot de passe
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fa-solid fa-lock"></i>
                                    </span>
                                    <input
                                        type="password"
                                        name="password_confirmation"
                                        id="password_confirmation"
                                        class="form-control"
                                        required
                                    >
                                </div>
                            </div>

                            {{-- Bouton d’inscription --}}
                            <button type="submit" class="btn btn-success w-100 mb-2 mt-1">
                                <i class="fa-solid fa-user-plus me-1"></i>
                                S'inscrire
                            </button>

                            {{-- Lien vers la page de connexion --}}
                            <a href="{{ route('login') }}" class="btn btn-link w-100">
                                <i class="fa-solid fa-arrow-right-to-bracket me-1"></i>
                                Déjà un compte ? Se connecter
                            </a>
                        </form>
                    </div>
                </div>

                {{-- Footer --}}
                <p class="text-center text-white-50 mt-3 small">
                    &copy; {{ date('Y') }} UADB Tontine
                </p>
            </div>
        </div>
    </div>

    {{-- JS Bootstrap --}}
    <script src="{{ asset('dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
