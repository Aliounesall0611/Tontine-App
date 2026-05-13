@extends('admin.app')

@section('contenu')
<h1>Modifier l’organisateur : {{ $organisateur->nom }} {{ $organisateur->prenom }}</h1>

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

<form action="{{ route('organisateurs.update', $organisateur) }}" method="POST" class="row g-3">
    @csrf
    @method('PUT')

    <div class="col-md-6">
        <label for="nom" class="form-label">Nom *</label>
        <input type="text" name="nom" id="nom"
               class="form-control @error('nom') is-invalid @enderror"
               value="{{ old('nom', $organisateur->nom) }}" required>
    </div>

    <div class="col-md-6">
        <label for="prenom" class="form-label">Prénom *</label>
        <input type="text" name="prenom" id="prenom"
               class="form-control @error('prenom') is-invalid @enderror"
               value="{{ old('prenom', $organisateur->prenom) }}" required>
    </div>

    <div class="col-md-6">
        <label for="telephone" class="form-label">Téléphone *</label>
        <input type="text" name="telephone" id="telephone"
               class="form-control @error('telephone') is-invalid @enderror"
               value="{{ old('telephone', $organisateur->telephone) }}" required>
    </div>

    <div class="col-md-6">
        <label for="cni" class="form-label">CNI *</label>
        <input type="text" name="cni" id="cni"
               class="form-control @error('cni') is-invalid @enderror"
               value="{{ old('cni', $organisateur->cni) }}" required>
    </div>

    <div class="col-md-6">
        <label for="adresse" class="form-label">Adresse</label>
        <input type="text" name="adresse" id="adresse"
               class="form-control @error('adresse') is-invalid @enderror"
               value="{{ old('adresse', $organisateur->adresse) }}">
    </div>

    <div class="col-md-6">
        <label for="date_naissance" class="form-label">Date de naissance *</label>
        <input type="date" name="date_naissance" id="date_naissance"
               class="form-control @error('date_naissance') is-invalid @enderror"
               value="{{ old('date_naissance', $organisateur->date_naissance) }}" required>
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="{{ route('organisateurs.index') }}" class="btn btn-secondary">Annuler</a>
    </div>
</form>
@endsection
