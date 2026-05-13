@extends('admin.app')

@section('contenu')
<div class="pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Mon compte</h1>
</div>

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

<form action="{{ route('profile.update') }}" method="POST" class="row g-3">
    @csrf

    <div class="col-md-6">
        <label for="name" class="form-label">Nom complet</label>
        <input type="text" name="name" id="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $user->name) }}" required>
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label">Adresse email</label>
        <input type="email" name="email" id="email"
               class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $user->email) }}" required>
    </div>

    <div class="col-md-6">
        <label for="password" class="form-label">Nouveau mot de passe</label>
        <input type="password" name="password" id="password"
               class="form-control @error('password') is-invalid @enderror">
        <small class="text-muted">Laissez vide pour ne pas changer le mot de passe.</small>
    </div>

    <div class="col-md-6">
        <label for="password_confirmation" class="form-label">
            Confirmer le mot de passe
        </label>
        <input type="password" name="password_confirmation" id="password_confirmation"
               class="form-control">
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-primary">
            Enregistrer les modifications
        </button>
    </div>
</form>
@endsection
