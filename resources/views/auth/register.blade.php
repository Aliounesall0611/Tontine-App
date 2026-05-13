<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8" />
    <title>Inscription - UADB Tontine</title>
    <link href="{{ asset('dist/css/bootstrap.min.css') }}" rel="stylesheet" />
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <h1 class="h4 mb-3 text-center">Créer un compte admin</h1>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $erreur)
                            <li>{{ $erreur }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.post') }}" class="card card-body">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Nom complet</label>
                    <input type="text" name="name" id="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Adresse email</label>
                    <input type="email" name="email" id="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" name="password" id="password"
                           class="form-control @error('password') is-invalid @enderror"
                           required>
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">
                        Confirmer le mot de passe
                    </label>
                    <input type="password" name="password_confirmation" id="password_confirmation"
                           class="form-control" required>
                </div>

                <button type="submit" class="btn btn-success w-100 mb-2">
                    S'inscrire
                </button>

                <a href="{{ route('login') }}" class="btn btn-link w-100">
                    Déjà un compte ? Se connecter
                </a>
            </form>
        </div>
    </div>
</div>

<script src="{{ asset('dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
