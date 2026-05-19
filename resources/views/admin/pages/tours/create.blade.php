@extends('admin.app')
{{-- Layout principal admin. --}}

@section('contenu')
<h1>Créer un tour</h1>

{{-- Affichage des erreurs de validation globales --}}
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

{{-- Formulaire de création d’un tour.
   Route : tours.store (resource controller), méthode POST. --}}
<form
    action="{{ route('tours.store') }}"
    method="POST"
    class="row g-3"
>
    @csrf

    {{-- Tontine liée au tour --}}
    <div class="col-md-4">
        <label for="tontine_id" class="form-label">Tontine *</label>
        <select
            name="tontine_id"
            id="tontine_id"
            class="form-select @error('tontine_id') is-invalid @enderror"
            required
        >
            <option value="">-- Choisir une tontine --</option>
            {{-- On liste toutes les tontines passées depuis le contrôleur.
               old('tontine_id') permet de garder la sélection si la validation échoue. [web:334][web:432] --}}
            @foreach($tontines as $tontine)
                <option
                    value="{{ $tontine->id }}"
                    {{ old('tontine_id') == $tontine->id ? 'selected' : '' }}
                >
                    {{ $tontine->nom }} ({{ $tontine->date_debut }})
                </option>
            @endforeach
        </select>
        @error('tontine_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Numéro de tour (ordre dans le planning) --}}
    <div class="col-md-4">
        <label for="numero_tour" class="form-label">Numéro de tour *</label>
        <input
            type="number"
            min="1"
            name="numero_tour"
            id="numero_tour"
            class="form-control @error('numero_tour') is-invalid @enderror"
            value="{{ old('numero_tour') }}"
            required
        >
        @error('numero_tour')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Date du tour (optionnelle) --}}
    <div class="col-md-4">
        <label for="date_tour" class="form-label">Date du tour</label>
        <input
            type="date"
            name="date_tour"
            id="date_tour"
            class="form-control @error('date_tour') is-invalid @enderror"
            value="{{ old('date_tour') }}"
        >
        @error('date_tour')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Bénéficiaire : membre qui reçoit la cagnotte à ce tour (optionnel) --}}
    <div class="col-md-6">
        <label for="beneficiaire_id" class="form-label">Bénéficiaire</label>
        <select
            name="beneficiaire_id"
            id="beneficiaire_id"
            class="form-select @error('beneficiaire_id') is-invalid @enderror"
        >
            <option value="">-- Aucun / à définir plus tard --</option>
            {{-- Liste des membres possibles comme bénéficiaires.
               On garde la sélection avec old('beneficiaire_id') en cas d’erreur. [web:334][web:432] --}}
            @foreach($membres as $membre)
                <option
                    value="{{ $membre->id }}"
                    {{ old('beneficiaire_id') == $membre->id ? 'selected' : '' }}
                >
                    {{ $membre->nom }} {{ $membre->prenom }} ({{ $membre->telephone }})
                </option>
            @endforeach
        </select>
        @error('beneficiaire_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Boutons d’action --}}
    <div class="col-12">
        <button type="submit" class="btn btn-success">
            Enregistrer le tour
        </button>
        <a href="{{ route('tours.index') }}" class="btn btn-secondary">
            Annuler
        </a>
    </div>
</form>
@endsection
