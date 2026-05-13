<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8" />
    <title>Connexion - UADB Tontine</title>
    <link href="{{ asset('dist/css/bootstrap.min.css') }}" rel="stylesheet" />
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <h1 class="h4 mb-3 text-center">Connexion admin</h1>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $erreur)
                            <li>{{ $erreur }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" class="card card-body">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Adresse email</label>
                    <input type="email" name="email" id="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" name="password" id="password"
                           class="form-control @error('password') is-invalid @enderror"
                           required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Se connecter
                </button>
                <a href="{{ route('register') }}" class="btn btn-link w-100 mt-2">
    Créer un compte
</a>
            </form>

        </div>

    </div>
</div>

<script src="{{ asset('dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
