@extends('admin.app')

@section('contenu')
<h1>Enregistrer une cotisation</h1>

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

<form action="{{ route('cotisations.store') }}" method="POST" class="row g-3">
    @csrf

    {{-- Membre --}}
    <div class="col-md-4">
        <label for="membre_id" class="form-label">Membre *</label>
        <select name="membre_id" id="membre_id"
                class="form-select @error('membre_id') is-invalid @enderror" required>
            <option value="">-- Choisir un membre --</option>
            @foreach($membres as $membre)
                <option value="{{ $membre->id }}" {{ old('membre_id') == $membre->id ? 'selected' : '' }}>
                    {{ $membre->nom }} {{ $membre->prenom }} ({{ $membre->telephone }})
                </option>
            @endforeach
        </select>
    </div>

    {{-- Tontine --}}
    <div class="col-md-4">
        <label for="tontine_id" class="form-label">Tontine *</label>
        <select name="tontine_id" id="tontine_id"
                class="form-select @error('tontine_id') is-invalid @enderror" required>
            <option value="">-- Choisir une tontine --</option>
            @foreach($tontines as $tontine)
                <option value="{{ $tontine->id }}" {{ old('tontine_id') == $tontine->id ? 'selected' : '' }}>
                    {{ $tontine->nom }} ({{ $tontine->date_debut }})
                </option>
            @endforeach
        </select>
    </div>

    {{-- Tour (optionnel) --}}
    <div class="col-md-4">
        <label for="tour_id" class="form-label">Tour</label>
        <select name="tour_id" id="tour_id"
                class="form-select @error('tour_id') is-invalid @enderror">
            <option value="">-- Aucun / Non défini --</option>
            @foreach($tours as $tour)
                <option value="{{ $tour->id }}" {{ old('tour_id') == $tour->id ? 'selected' : '' }}>
                    Tontine: {{ $tour->tontine->nom ?? 'N/A' }} - Tour {{ $tour->numero_tour }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Montant --}}
    <div class="col-md-6">
        <label for="montant" class="form-label">Montant *</label>
        <input type="number" step="0.01" min="0"
               name="montant" id="montant"
               class="form-control @error('montant') is-invalid @enderror"
               value="{{ old('montant') }}" required>
    </div>

    {{-- Date de paiement --}}
    <div class="col-md-6">
        <label for="date_paiement" class="form-label">Date de paiement *</label>
        <input type="date"
               name="date_paiement" id="date_paiement"
               class="form-control @error('date_paiement') is-invalid @enderror"
               value="{{ old('date_paiement') }}" required>
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-success">Enregistrer</button>
        <a href="{{ route('cotisations.index') }}" class="btn btn-secondary">Annuler</a>
    </div>
</form>
@endsection
