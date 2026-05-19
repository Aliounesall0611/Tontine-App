@extends('admin.app')
{{-- Layout principal de l’admin. On utilise la même base que les autres pages. --}}

@section('contenu')
<div class="pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Mon compte</h1>
</div>

{{-- Message de succès après mise à jour du profil.
   Côté contrôleur : return back()->with('success', 'Profil mis à jour'); [web:352][web:386] --}}
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

{{-- Affichage des erreurs de validation globales (tous les champs) --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $erreur)
                <li>{{ $erreur }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Formulaire de mise à jour du profil.
   Route : profile.update (POST ici, tu peux aussi choisir PATCH/PUT si tu veux coller au REST). --}}
<form
    action="{{ route('profile.update') }}"
    method="POST"
    class="row g-3"
>
    @csrf

    {{-- Nom complet --}}
    <div class="col-md-6">
        <label for="name" class="form-label">Nom complet</label>
        <input
            type="text"
            name="name"
            id="name"
            class="form-control @error('name') is-invalid @enderror"
            {{-- old('name', $user->name) :
               - si la validation échoue, on réaffiche la valeur saisie
               - sinon, on affiche la valeur actuelle de l’utilisateur connecté. [web:343][web:334] --}}
            value="{{ old('name', $user->name) }}"
            required
        >
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Adresse email --}}
    <div class="col-md-6">
        <label for="email" class="form-label">Adresse email</label>
        <input
            type="email"
            name="email"
            id="email"
            class="form-control @error('email') is-invalid @enderror"
            value="{{ old('email', $user->email) }}"
            required
        >
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Nouveau mot de passe (optionnel) --}}
    <div class="col-md-6">
        <label for="password" class="form-label">Nouveau mot de passe</label>
        <input
            type="password"
            name="password"
            id="password"
            class="form-control @error('password') is-invalid @enderror"
        >
        <small class="text-muted">
            Laissez vide pour ne pas changer le mot de passe.
        </small>
        @error('password')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    {{-- Confirmation du mot de passe --}}
    <div class="col-md-6">
        <label for="password_confirmation" class="form-label">
            Confirmer le mot de passe
        </label>
        <input
            type="password"
            name="password_confirmation"
            id="password_confirmation"
            class="form-control"
        >
        {{-- La validation côté contrôleur doit utiliser "confirmed" sur le champ password
           pour vérifier la correspondance avec password_confirmation. [web:408] --}}
    </div>

    {{-- Bouton de soumission --}}
    <div class="col-12">
        <button type="submit" class="btn btn-primary">
            Enregistrer les modifications
        </button>
    </div>
</form>
@endsection
