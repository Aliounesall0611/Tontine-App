@extends('admin.app')

@section('contenu')
<h1>Modifier le tour n°{{ $tour->numero_tour }}</h1>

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

<form action="{{ route('tours.update', $tour) }}" method="POST" class="row g-3">
    @csrf
    @method('PUT')

    <div class="col-md-4">
        <label for="tontine_id" class="form-label">Tontine *</label>
        <select name="tontine_id" id="tontine_id"
                class="form-select @error('tontine_id') is-invalid @enderror" required>
            @foreach($tontines as $tontine)
                <option value="{{ $tontine->id }}"
                    {{ old('tontine_id', $tour->tontine_id) == $tontine->id ? 'selected' : '' }}>
                    {{ $tontine->nom }} ({{ $tontine->date_debut }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label for="numero_tour" class="form-label">Numéro de tour *</label>
        <input type="number" min="1"
               name="numero_tour" id="numero_tour"
               class="form-control @error('numero_tour') is-invalid @enderror"
               value="{{ old('numero_tour', $tour->numero_tour) }}" required>
    </div>

    <div class="col-md-4">
        <label for="date_tour" class="form-label">Date du tour</label>
        <input type="date"
               name="date_tour" id="date_tour"
               class="form-control @error('date_tour') is-invalid @enderror"
               value="{{ old('date_tour', $tour->date_tour) }}">
    </div>

    <div class="col-md-6">
        <label for="beneficiaire_id" class="form-label">Bénéficiaire</label>
        <select name="beneficiaire_id" id="beneficiaire_id"
                class="form-select @error('beneficiaire_id') is-invalid @enderror">
            <option value="">-- Aucun / à définir plus tard --</option>
            @foreach($membres as $membre)
                <option value="{{ $membre->id }}"
                    {{ old('beneficiaire_id', $tour->beneficiaire_id) == $membre->id ? 'selected' : '' }}>
                    {{ $membre->nom }} {{ $membre->prenom }} ({{ $membre->telephone }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="{{ route('tours.index') }}" class="btn btn-secondary">Annuler</a>
    </div>
</form>
@endsection
