@extends('admin.app')
{{-- On étend le layout principal de la partie admin.
   Cela permet de réutiliser le même header, sidebar, etc. --}}

@section('titre', 'Enregistrer une cotisation')
{{-- On définit le titre de la page, utilisé dans le layout admin.app --}}

@section('contenu')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center pt-3 pb-2 mb-4 border-bottom">
    <div>
        <h1 class="h2 mb-1">Nouvelle cotisation</h1>
        <p class="text-muted mb-0">
            Enregistrez une nouvelle cotisation et associez-la à un membre et une tontine.
        </p>
    </div>
</div>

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

<div class="card shadow-sm">
    <div class="card-body">
        {{-- Formulaire de création de cotisation.
           Méthode POST vers la route cotisations.store --}}
        <form action="{{ route('cotisations.store') }}" method="POST" class="row g-4">
            @csrf
            {{-- Token CSRF obligatoire pour sécuriser le formulaire
               contre les attaques de type cross-site request forgery. [web:338][web:340] --}}

            {{-- Sélection du membre --}}
            <div class="col-md-6">
                <label for="membre_id" class="form-label">Membre *</label>
                <select
                    name="membre_id"
                    id="membre_id"
                    class="form-select @error('membre_id') is-invalid @enderror"
                    required
                >
                    <option value="">-- Choisir un membre --</option>
                    @foreach($membres as $membre)
                        <option
                            value="{{ $membre->id }}"
                            {{ old('membre_id') == $membre->id ? 'selected' : '' }}
                        >
                            {{ $membre->nom }} {{ $membre->prenom }} ({{ $membre->telephone }})
                        </option>
                    @endforeach
                </select>
                {{-- Affichage de l'erreur spécifique au champ membre_id --}}
                @error('membre_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Sélection de la tontine --}}
            <div class="col-md-6">
                <label for="tontine_id" class="form-label">Tontine *</label>
                <select
                    name="tontine_id"
                    id="tontine_id"
                    class="form-select @error('tontine_id') is-invalid @enderror"
                    required
                >
                    <option value="">-- Choisir une tontine --</option>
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

            {{-- Montant de la cotisation --}}
            <div class="col-md-6">
                <label for="montant" class="form-label">Montant *</label>
                <input
                    type="number"
                    step="0.01"
                    min="0"
                    name="montant"
                    id="montant"
                    class="form-control @error('montant') is-invalid @enderror"
                    value="{{ old('montant') }}"
                    required
                >
                @error('montant')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Date du paiement --}}
            <div class="col-md-6">
                <label for="date_paiement" class="form-label">Date de paiement *</label>
                <input
                    type="date"
                    name="date_paiement"
                    id="date_paiement"
                    class="form-control @error('date_paiement') is-invalid @enderror"
                    value="{{ old('date_paiement') }}"
                    required
                >
                @error('date_paiement')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Tour optionnel relié à cette cotisation --}}
            <div class="col-12">
                <label for="tour_id" class="form-label">Tour (optionnel)</label>
                <select
                    name="tour_id"
                    id="tour_id"
                    class="form-select @error('tour_id') is-invalid @enderror"
                >
                    <option value="">-- Aucun / Non défini --</option>
                    @foreach($tours as $tour)
                        <option
                            value="{{ $tour->id }}"
                            {{ old('tour_id') == $tour->id ? 'selected' : '' }}
                        >
                            Tontine: {{ $tour->tontine->nom ?? 'N/A' }} - Tour {{ $tour->numero_tour }}
                        </option>
                    @endforeach
                </select>
                @error('tour_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Boutons d'action --}}
            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-success">Enregistrer</button>
                <a href="{{ route('cotisations.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
