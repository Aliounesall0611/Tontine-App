@extends('admin.app')
{{-- On utilise le layout principal de l’admin pour garder le même design (header, sidebar, etc.). --}}

@section('contenu')
<h1>Ajouter un organisateur</h1>

{{-- Affichage des erreurs de validation globales.
   Le contrôleur doit renvoyer une réponse avec des erreurs (ex: $request->validate())
   pour peupler la variable $errors automatiquement. [web:335][web:375] --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Erreurs :</strong>
        <ul class="mb-0">
            @foreach ($errors->all() as $erreur)
                <li>{{ $erreur }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Formulaire de création d’un organisateur.
   Action : route organisateurs.store (méthode POST). --}}
<form action="{{ route('organisateurs.store') }}" method="POST" class="row g-3">
    @csrf
    {{-- Token CSRF obligatoire pour sécuriser le formulaire. --}}

    {{-- Champ nom --}}
    <div class="col-md-6">
        <label for="nom" class="form-label">Nom *</label>
        <input
            type="text"
            name="nom"
            id="nom"
            class="form-control @error('nom') is-invalid @enderror"
            {{-- old('nom') permet de réafficher la valeur saisie si la validation échoue. [web:334] --}}
            value="{{ old('nom') }}"
            required
        >
        @error('nom')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Champ prénom --}}
    <div class="col-md-6">
        <label for="prenom" class="form-label">Prénom *</label>
        <input
            type="text"
            name="prenom"
            id="prenom"
            class="form-control @error('prenom') is-invalid @enderror"
            value="{{ old('prenom') }}"
            required
        >
        @error('prenom')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Champ téléphone --}}
    <div class="col-md-6">
        <label for="telephone" class="form-label">Téléphone *</label>
        <input
            type="text"
            name="telephone"
            id="telephone"
            class="form-control @error('telephone') is-invalid @enderror"
            value="{{ old('telephone') }}"
            required
        >
        @error('telephone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Champ CNI --}}
    <div class="col-md-6">
        <label for="cni" class="form-label">CNI *</label>
        <input
            type="text"
            name="cni"
            id="cni"
            class="form-control @error('cni') is-invalid @enderror"
            value="{{ old('cni') }}"
            required
        >
        @error('cni')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Champ adresse (optionnel) --}}
    <div class="col-md-6">
        <label for="adresse" class="form-label">Adresse</label>
        <input
            type="text"
            name="adresse"
            id="adresse"
            class="form-control @error('adresse') is-invalid @enderror"
            value="{{ old('adresse') }}"
        >
        @error('adresse')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Champ date de naissance --}}
    <div class="col-md-6">
        <label for="date_naissance" class="form-label">Date de naissance *</label>
        <input
            type="date"
            name="date_naissance"
            id="date_naissance"
            class="form-control @error('date_naissance') is-invalid @enderror"
            value="{{ old('date_naissance') }}"
            required
        >
        @error('date_naissance')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Boutons d’action --}}
    <div class="col-12">
        <button type="submit" class="btn btn-success">
            Enregistrer
        </button>
        <a href="{{ route('organisateurs.index') }}" class="btn btn-secondary">
            Annuler
        </a>
    </div>
</form>
@endsection
