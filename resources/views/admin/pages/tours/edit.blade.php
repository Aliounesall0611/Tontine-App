@extends('admin.app')
{{-- Layout principal admin. --}}

@section('contenu')
<h1>Modifier le tour n°{{ $tour->numero_tour }}</h1>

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

{{-- Formulaire d’édition du tour.
   Route : tours.update, méthode PUT. --}}
<form
    action="{{ route('tours.update', $tour) }}"
    method="POST"
    class="row g-3"
>
    @csrf
    @method('PUT')

    {{-- Tontine associée --}}
    <div class="col-md-4">
        <label for="tontine_id" class="form-label">Tontine *</label>
        <select
            name="tontine_id"
            id="tontine_id"
            class="form-select @error('tontine_id') is-invalid @enderror"
            required
        >
            @foreach($tontines as $tontine)
                <option
                    value="{{ $tontine->id }}"
                    {{-- old('tontine_id', $tour->tontine_id) :
                       - si la validation échoue, on garde la sélection saisie
                       - sinon, on prend la tontine déjà liée au tour. [web:344][web:435][web:334] --}}
                    {{ old('tontine_id', $tour->tontine_id) == $tontine->id ? 'selected' : '' }}
                >
                    {{ $tontine->nom }} ({{ $tontine->date_debut }})
                </option>
            @endforeach
        </select>
        @error('tontine_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Numéro de tour --}}
    <div class="col-md-4">
        <label for="numero_tour" class="form-label">Numéro de tour *</label>
        <input
            type="number"
            min="1"
            name="numero_tour"
            id="numero_tour"
            class="form-control @error('numero_tour') is-invalid @enderror"
            value="{{ old('numero_tour', $tour->numero_tour) }}"
            required
        >
        @error('numero_tour')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Date du tour --}}
    <div class="col-md-4">
        <label for="date_tour" class="form-label">Date du tour</label>
        <input
            type="date"
            name="date_tour"
            id="date_tour"
            class="form-control @error('date_tour') is-invalid @enderror"
            {{-- Si tu castes date_tour en date/Carbon dans le modèle, tu peux utiliser format('Y-m-d').
               Ici tu passes directement $tour->date_tour, qui doit déjà être au bon format pour l’input date. --}}
            value="{{ old('date_tour', $tour->date_tour) }}"
        >
        @error('date_tour')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Bénéficiaire du tour --}}
    <div class="col-md-6">
        <label for="beneficiaire_id" class="form-label">Bénéficiaire</label>
        <select
            name="beneficiaire_id"
            id="beneficiaire_id"
            class="form-select @error('beneficiaire_id') is-invalid @enderror"
        >
            <option value="">-- Aucun / à définir plus tard --</option>
            @foreach($membres as $membre)
                <option
                    value="{{ $membre->id }}"
                    {{ old('beneficiaire_id', $tour->beneficiaire_id) == $membre->id ? 'selected' : '' }}
                >
                    {{ $membre->nom }} {{ $membre->prenom }} ({{ $membre->telephone }})
                </option>
            @endforeach
        </select>
        @error('beneficiaire_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Boutons --}}
    <div class="col-12">
        <button type="submit" class="btn btn-primary">
            Mettre à jour
        </button>
        <a href="{{ route('tours.index') }}" class="btn btn-secondary">
            Annuler
        </a>
    </div>
</form>
@endsection
