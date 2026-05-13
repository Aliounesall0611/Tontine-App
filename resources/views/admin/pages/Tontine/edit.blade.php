@extends('admin.app')

@section('titre', 'Modifier une tontine')

@section('contenu')
<div class="pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Modifier la tontine : {{ $tontine->nom }}</h1>
</div>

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

<form action="{{ route('tontines.update', $tontine) }}" method="POST" class="row g-3">
    @csrf
    @method('PUT')

    <div class="col-md-6">
        <label for="nom" class="form-label">Nom *</label>
        <input type="text" name="nom" id="nom"
               class="form-control @error('nom') is-invalid @enderror"
               value="{{ old('nom', $tontine->nom) }}" required>
    </div>

    <div class="col-md-6">
        <label for="organisateur_id" class="form-label">Organisateur *</label>
        <select name="organisateur_id" id="organisateur_id"
                class="form-select @error('organisateur_id') is-invalid @enderror" required>
            <option value="">-- Choisir un organisateur --</option>
            @foreach($organisateurs as $organisateur)
                <option value="{{ $organisateur->id }}"
                        {{ old('organisateur_id', $tontine->organisateur_id) == $organisateur->id ? 'selected' : '' }}>
                    {{ $organisateur->nom }} {{ $organisateur->prenom }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label for="date_debut" class="form-label">Date de début *</label>
        <input type="date" name="date_debut" id="date_debut"
               class="form-control @error('date_debut') is-invalid @enderror"
               value="{{ old('date_debut', $tontine->date_debut) }}" required>
    </div>

    <div class="col-md-4">
        <label for="montant_base" class="form-label">Montant de base *</label>
        <input type="number" step="0.01" min="0"
               name="montant_base" id="montant_base"
               class="form-control @error('montant_base') is-invalid @enderror"
               value="{{ old('montant_base', $tontine->montant_base) }}" required>
    </div>

    <div class="col-md-4">
        <label for="nbre_personne" class="form-label">Nombre de personnes *</label>
        <input type="number" min="1"
               name="nbre_personne" id="nbre_personne"
               class="form-control @error('nbre_personne') is-invalid @enderror"
               value="{{ old('nbre_personne', $tontine->nbre_personne) }}" required>
    </div>

    <div class="col-md-4">
        <label for="taux" class="form-label">Taux (%) *</label>
        <input type="number" step="0.01" min="0"
               name="taux" id="taux"
               class="form-control @error('taux') is-invalid @enderror"
               value="{{ old('taux', $tontine->taux) }}" required>
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="{{ route('tontines.index') }}" class="btn btn-secondary">Annuler</a>
    </div>
</form>
@endsection
