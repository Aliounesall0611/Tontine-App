@extends('layouts.app')

@section('title', 'Modifier la tontine')
@section('page-title', 'Modifier la tontine')
@section('page-subtitle', $tontine->nom)

@section('content')
<div class="card">
    <div class="card-header bg-warning text-white">
        <i class="fas fa-edit me-2"></i> Formulaire de modification
    </div>
    <div class="card-body">
        <form action="{{ route('organisateur.tontines.update', $tontine) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-4">
                <!-- Nom de la tontine -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Nom de la tontine <span class="text-danger">*</span></label>
                        <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                               value="{{ old('nom', $tontine->nom) }}" required>
                        @error('nom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Date de début -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Date de début <span class="text-danger">*</span></label>
                        <input type="date" name="date_debut" class="form-control @error('date_debut') is-invalid @enderror"
                               value="{{ old('date_debut', $tontine->date_debut) }}" required>
                        @error('date_debut')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Montant base -->
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-label">Montant par personne <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">FCFA</span>
                            <input type="number" name="montant_base" class="form-control @error('montant_base') is-invalid @enderror"
                                   value="{{ old('montant_base', $tontine->montant_base) }}" step="0.01" required>
                        </div>
                        @error('montant_base')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Nombre de personnes -->
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-label">Nombre de participants <span class="text-danger">*</span></label>
                        <input type="number" name="nbre_personne" class="form-control @error('nbre_personne') is-invalid @enderror"
                               value="{{ old('nbre_personne', $tontine->nbre_personne) }}" min="2" required>
                        @error('nbre_personne')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Taux d'intérêt -->
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-label">Taux d'intérêt (%)</label>
                        <div class="input-group">
                            <input type="number" name="taux" class="form-control @error('taux') is-invalid @enderror"
                                   value="{{ old('taux', $tontine->taux) }}" step="0.1" min="0">
                            <span class="input-group-text">%</span>
                        </div>
                        @error('taux')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Montant total (calculé automatiquement) -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Montant total</label>
                        <div class="input-group">
                            <span class="input-group-text">FCFA</span>
                            <input type="text" id="montant_total" class="form-control"
                                   value="{{ number_format(old('montant_total', $tontine->montant_total), 0, ',', ' ') }}" readonly style="background-color: #f8f9fa;">
                        </div>
                        <small class="text-muted">Calculé automatiquement : montant × nombre de personnes</small>
                    </div>
                    <input type="hidden" name="montant_total" id="montant_total_hidden" value="{{ old('montant_total', $tontine->montant_total) }}">
                </div>

                <!-- Montant avec taux (calculé automatiquement) -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Montant avec intérêt</label>
                        <div class="input-group">
                            <span class="input-group-text">FCFA</span>
                            <input type="text" id="montant_taux" class="form-control"
                                   value="{{ number_format(old('montant_taux', $tontine->montant_taux), 0, ',', ' ') }}" readonly style="background-color: #f8f9fa;">
                        </div>
                        <small class="text-muted">Calculé automatiquement : montant × (1 + taux%)</small>
                    </div>
                    <input type="hidden" name="montant_taux" id="montant_taux_hidden" value="{{ old('montant_taux', $tontine->montant_taux) }}">
                </div>

                <!-- Sélection des membres -->
                <div class="col-12">
                    <div class="form-group">
                        <label class="form-label">Membres participants <span class="text-danger">*</span></label>
                        <select name="membres[]" class="form-select @error('membres') is-invalid @enderror"
                                multiple style="height: 200px;" required>
                            @if($membres->isEmpty())
                                <option value="" disabled>Aucun membre disponible</option>
                            @else
                                @foreach($membres as $membre)
                                    <option value="{{ $membre->id }}"
                                        {{ in_array($membre->id, old('membres', $tontine->membres->pluck('id')->toArray())) ? 'selected' : '' }}>
                                        {{ $membre->prenom }} {{ $membre->nom }} - {{ $membre->email }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                        @error('membres')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Maintenez Ctrl (ou Cmd sur Mac) pour sélectionner plusieurs membres</small>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save me-1"></i> Mettre à jour
                </button>
                <a href="{{ route('organisateur.tontines.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Annuler
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const montantBase = document.querySelector('input[name="montant_base"]');
        const nbrePersonne = document.querySelector('input[name="nbre_personne"]');
        const taux = document.querySelector('input[name="taux"]');
        const montantTotal = document.getElementById('montant_total');
        const montantTotalHidden = document.getElementById('montant_total_hidden');
        const montantTaux = document.getElementById('montant_taux');
        const montantTauxHidden = document.getElementById('montant_taux_hidden');

        function calculerMontants() {
            const base = parseFloat(montantBase.value) || 0;
            const nb = parseInt(nbrePersonne.value) || 0;
            const t = parseFloat(taux.value) || 0;

            // Calcul du montant total
            const total = base * nb;
            montantTotal.value = total.toLocaleString('fr-FR', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
            montantTotalHidden.value = total;

            // Calcul du montant avec taux
            const totalAvecTaux = total * (1 + (t / 100));
            montantTaux.value = totalAvecTaux.toLocaleString('fr-FR', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
            montantTauxHidden.value = totalAvecTaux;
        }

        montantBase.addEventListener('input', calculerMontants);
        nbrePersonne.addEventListener('input', calculerMontants);
        taux.addEventListener('input', calculerMontants);

        // Calcul initial
        calculerMontants();
    });
</script>
@endpush
@endsection
