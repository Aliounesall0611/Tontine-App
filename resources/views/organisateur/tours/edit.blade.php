@extends('layouts.app')

@section('title', 'Modifier le tour')
@section('page-title', 'Modifier le tour')
@section('page-subtitle', 'Modification du tour n°' . $tour->numero_tour . ' pour : ' . $tontine->nom)

@section('content')
<div class="card">
    <div class="card-header bg-warning text-white">
        <i class="fas fa-edit me-2"></i> Formulaire de modification
    </div>
    <div class="card-body">
        <form action="{{ route('organisateur.tours.update', [$tontine, $tour]) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Numéro du tour <span class="text-danger">*</span></label>
                        <input type="number" name="numero" class="form-control @error('numero') is-invalid @enderror"
                               value="{{ old('numero', $tour->numero_tour) }}" required>
                        @error('numero')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Date du tour <span class="text-danger">*</span></label>
                        <input type="date" name="date" class="form-control @error('date') is-invalid @enderror"
                               value="{{ old('date', $tour->date) }}" required>
                        @error('date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Montant <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">FCFA</span>
                            <input type="number" name="montant" class="form-control @error('montant') is-invalid @enderror"
                                   value="{{ old('montant', $tour->montant) }}" step="0.01" required>
                        </div>
                        @error('montant')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Statut <span class="text-danger">*</span></label>
                        <select name="statut" class="form-select @error('statut') is-invalid @enderror" required>
                            <option value="ouvert" {{ old('statut', $tour->statut) == 'ouvert' ? 'selected' : '' }}>Ouvert</option>
                            <option value="clos" {{ old('statut', $tour->statut) == 'clos' ? 'selected' : '' }}>Fermé</option>
                        </select>
                        @error('statut')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Bénéficiaire <span class="text-danger">*</span></label>
                        <select name="beneficiaire_id" class="form-select @error('beneficiaire_id') is-invalid @enderror" required>
                            <option value="">-- Sélectionner un bénéficiaire --</option>
                            @foreach($tontine->membres as $membre)
                                <option value="{{ $membre->id }}" {{ old('beneficiaire_id', $tour->beneficiaire_id) == $membre->id ? 'selected' : '' }}>
                                    {{ $membre->prenom }} {{ $membre->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('beneficiaire_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Sélectionnez le membre qui recevra ce tour</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Terminé</label>
                        <select name="termine" class="form-select @error('termine') is-invalid @enderror">
                            <option value="0" {{ old('termine', $tour->termine) == '0' ? 'selected' : '' }}>Non</option>
                            <option value="1" {{ old('termine', $tour->termine) == '1' ? 'selected' : '' }}>Oui</option>
                        </select>
                        @error('termine')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                                  rows="3" placeholder="Description du tour (optionnel)">{{ old('description', $tour->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save me-1"></i> Mettre à jour
                </button>
                <a href="{{ route('organisateur.tours.index', $tontine) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
