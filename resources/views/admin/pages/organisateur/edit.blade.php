@extends('admin.app')
{{-- On reste sur le layout admin pour garder la même structure et le même design. --}}

@section('contenu')
<h1>
    Modifier l’organisateur :
    {{ $organisateur->nom }} {{ $organisateur->prenom }}
</h1>

{{-- Affichage des erreurs de validation globales, comme dans le create --}}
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

{{-- Formulaire de mise à jour.
   On appelle la route organisateurs.update (resource controller) avec la méthode PUT. --}}
<form
    action="{{ route('organisateurs.update', $organisateur) }}"
    method="POST"
    class="row g-3"
>
    @csrf
    @method('PUT')
    {{-- @method('PUT') sert à "simuler" une requête HTTP PUT,
       car les formulaires HTML ne supportent que GET/POST. [web:349][web:380] --}}

    {{-- Champ nom --}}
    <div class="col-md-6">
        <label for="nom" class="form-label">Nom *</label>
        <input
            type="text"
            name="nom"
            id="nom"
            class="form-control @error('nom') is-invalid @enderror"
            {{-- old('nom', $organisateur->nom) :
               - si la validation échoue, on réaffiche la valeur saisie par l’utilisateur
               - sinon, on préremplit avec la valeur actuelle en base. [web:343][web:344][web:334] --}}
            value="{{ old('nom', $organisateur->nom) }}"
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
            value="{{ old('prenom', $organisateur->prenom) }}"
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
            value="{{ old('telephone', $organisateur->telephone) }}"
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
            value="{{ old('cni', $organisateur->cni) }}"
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
            value="{{ old('adresse', $organisateur->adresse) }}"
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
            value="{{ old('date_naissance', $organisateur->date_naissance) }}"
            required
        >
        @error('date_naissance')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Boutons d’action --}}
    <div class="col-12">
        <button type="submit" class="btn btn-primary">
            Mettre à jour
        </button>
        <a href="{{ route('organisateurs.index') }}" class="btn btn-secondary">
            Annuler
        </a>
    </div>
</form>
@endsection
