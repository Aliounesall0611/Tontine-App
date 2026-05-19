@extends('admin.app')
{{-- Layout principal côté admin. --}}

@section('titre', 'Modifier une tontine')
{{-- Titre de la page pour le layout admin.app --}}

@section('contenu')
<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-4 border-bottom">
    <div>
        <h1 class="h2 mb-0 page-title">
            Modifier la tontine : {{ $tontine->nom }}
        </h1>
        <div class="text-muted small mt-1">
            {{-- Affichage de la date de création de la tontine --}}
            Créée le {{ $tontine->created_at?->format('d/m/Y') ?? '-' }}
        </div>
    </div>

    <div class="d-flex gap-2">
        <a
            href="{{ route('tontines.index') }}"
            class="btn btn-outline-secondary btn-sm"
        >
            <i class="bi bi-arrow-left-circle me-1"></i> Retour à la liste
        </a>
    </div>
</div>

{{-- Erreurs de validation globales --}}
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

<div class="card shadow-sm border-0">
    <div class="card-header bg-white border-0">
        <h5 class="card-title mb-0">
            <i class="bi bi-pencil-square me-1"></i> Formulaire de modification
        </h5>
    </div>
    <div class="card-body">
        {{-- Formulaire de mise à jour de la tontine.
           Route : tontines.update (resource controller), méthode PUT. --}}
        <form
            action="{{ route('tontines.update', $tontine) }}"
            method="POST"
            class="row g-3"
        >
            @csrf
            @method('PUT')

            {{-- Ligne 1 : nom + organisateur --}}
            <div class="col-md-6">
                <label for="nom" class="form-label">Nom *</label>
                <input
                    type="text"
                    name="nom"
                    id="nom"
                    class="form-control @error('nom') is-invalid @enderror"
                    {{-- old('nom', $tontine->nom) :
                       - si validation échoue, on réaffiche la saisie
                       - sinon, on affiche la valeur actuelle de la tontine. [web:343][web:345] --}}
                    value="{{ old('nom', $tontine->nom) }}"
                    required
                >
                @error('nom')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="organisateur_id" class="form-label">Organisateur *</label>
                <select
                    name="organisateur_id"
                    id="organisateur_id"
                    class="form-select @error('organisateur_id') is-invalid @enderror"
                    required
                >
                    <option value="">-- Choisir un organisateur --</option>
                    @foreach($organisateurs as $organisateur)
                        <option
                            value="{{ $organisateur->id }}"
                            {{ old('organisateur_id', $tontine->organisateur_id) == $organisateur->id ? 'selected' : '' }}
                        >
                            {{ $organisateur->nom }} {{ $organisateur->prenom }}
                        </option>
                    @endforeach
                </select>
                @error('organisateur_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Ligne 2 : dates + fréquence --}}
            <div class="col-md-4">
                <label for="date_debut" class="form-label">Date de début *</label>
                <input
                    type="date"
                    name="date_debut"
                    id="date_debut"
                    class="form-control @error('date_debut') is-invalid @enderror"
                    {{-- On formate la date en Y-m-d pour le champ date HTML.
                       Grâce au cast 'date' dans le modèle Tontine, date_debut est un objet Carbon,
                       donc on peut appeler format('Y-m-d') dessus. [web:416][web:418] --}}
                    value="{{ old('date_debut', optional($tontine->date_debut)->format('Y-m-d')) }}"
                    required
                >
                @error('date_debut')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="date_fin" class="form-label">Date de fin</label>
                <input
                    type="date"
                    name="date_fin"
                    id="date_fin"
                    class="form-control @error('date_fin') is-invalid @enderror"
                    value="{{ old('date_fin', optional($tontine->date_fin)->format('Y-m-d')) }}"
                >
                @error('date_fin')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="frequence" class="form-label">Fréquence</label>
                <select
                    name="frequence"
                    id="frequence"
                    class="form-select @error('frequence') is-invalid @enderror"
                >
                    <option value="">-- Sélectionner --</option>
                    @php
                        // On stocke la valeur (old ou actuelle) dans une variable pour simplifier les conditions.
                        $freq = old('frequence', $tontine->frequence);
                    @endphp
                    <option value="hebdomadaire" {{ $freq === 'hebdomadaire' ? 'selected' : '' }}>
                        Hebdomadaire
                    </option>
                    <option value="mensuelle" {{ $freq === 'mensuelle' ? 'selected' : '' }}>
                        Mensuelle
                    </option>
                    <option value="quotidienne" {{ $freq === 'quotidienne' ? 'selected' : '' }}>
                        Quotidienne
                    </option>
                </select>
                @error('frequence')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Ligne 3 : montants + participants --}}
            <div class="col-md-4">
                <label for="montant_base" class="form-label">Montant de base *</label>
                <input
                    type="number"
                    step="0.01"
                    min="0"
                    name="montant_base"
                    id="montant_base"
                    class="form-control @error('montant_base') is-invalid @enderror"
                    value="{{ old('montant_base', $tontine->montant_base) }}"
                    required
                >
                @error('montant_base')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="nbre_personne" class="form-label">Nombre de personnes *</label>
                <input
                    type="number"
                    min="1"
                    name="nbre_personne"
                    id="nbre_personne"
                    class="form-control @error('nbre_personne') is-invalid @enderror"
                    value="{{ old('nbre_personne', $tontine->nbre_personne) }}"
                    required
                >
                @error('nbre_personne')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="taux" class="form-label">Taux (%) *</label>
                <input
                    type="number"
                    step="0.01"
                    min="0"
                    name="taux"
                    id="taux"
                    class="form-control @error('taux') is-invalid @enderror"
                    value="{{ old('taux', $tontine->taux) }}"
                    required
                >
                @error('taux')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Description --}}
            <div class="col-12">
                <label for="description" class="form-label">Description</label>
                <textarea
                    name="description"
                    id="description"
                    rows="3"
                    class="form-control @error('description') is-invalid @enderror"
                >{{ old('description', $tontine->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Boutons --}}
            <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check2 me-1"></i> Mettre à jour
                </button>
                <a href="{{ route('tontines.index') }}" class="btn btn-secondary">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
