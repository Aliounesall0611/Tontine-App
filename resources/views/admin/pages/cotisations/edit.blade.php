@extends('admin.app')
{{-- On réutilise le layout principal de l’admin (header, sidebar, etc.). --}}

@section('titre', 'Modifier une cotisation')
{{-- Titre de la page, affiché dans le layout admin.app --}}

@section('contenu')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center pt-3 pb-2 mb-4 border-bottom">
    <div>
        <h1 class="h2 mb-1">Modifier une cotisation</h1>
        <p class="text-muted mb-0">
            Mettez à jour les informations de cette cotisation.
        </p>
    </div>
</div>

{{-- Affichage des erreurs de validation globales (toutes les erreurs) --}}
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
        {{-- Formulaire d’édition : on pointe vers la route cotisations.update
           et on passe la cotisation à modifier (route resource). --}}
        <form action="{{ route('cotisations.update', $cotisation) }}" method="POST" class="row g-4">
            @csrf
            @method('PUT')
            {{-- @method('PUT') permet de "spoof" la méthode HTTP PUT,
               car les formulaires HTML ne supportent que GET/POST. [web:347][web:351] --}}

            {{-- Champ montant --}}
            <div class="col-md-6">
                <label for="montant" class="form-label">Montant *</label>
                <input
                    type="number"
                    name="montant"
                    id="montant"
                    class="form-control @error('montant') is-invalid @enderror"
                    {{-- old('montant', $cotisation->montant) :
                       - si validation échoue, on réaffiche la dernière valeur saisie
                       - sinon, on affiche la valeur actuelle en base (montant de la cotisation) [web:343][web:344] --}}
                    value="{{ old('montant', $cotisation->montant) }}"
                    required
                >
                @error('montant')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Champ date de paiement --}}
            <div class="col-md-6">
                <label for="date_paiement" class="form-label">Date de paiement *</label>
                <input
                    type="date"
                    name="date_paiement"
                    id="date_paiement"
                    class="form-control @error('date_paiement') is-invalid @enderror"
                    value="{{ old('date_paiement', $cotisation->date_paiement) }}"
                    required
                >
                @error('date_paiement')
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
                    <option value="">-- Sélectionner une tontine --</option>
                    @foreach ($tontines as $tontine)
                        <option
                            value="{{ $tontine->id }}"
                            {{-- On compare la valeur old() (si présente) sinon la valeur en base --}}
                            {{ old('tontine_id', $cotisation->tontine_id) == $tontine->id ? 'selected' : '' }}
                        >
                            {{ $tontine->nom }}
                        </option>
                    @endforeach
                </select>
                @error('tontine_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Sélection du membre --}}
            <div class="col-md-6">
                <label for="membre_id" class="form-label">Membre *</label>
                <select
                    name="membre_id"
                    id="membre_id"
                    class="form-select @error('membre_id') is-invalid @enderror"
                    required
                >
                    <option value="">-- Sélectionner un membre --</option>
                    @foreach ($membres as $membre)
                        <option
                            value="{{ $membre->id }}"
                            {{ old('membre_id', $cotisation->membre_id) == $membre->id ? 'selected' : '' }}
                        >
                            {{ $membre->nom }} {{ $membre->prenom }}
                        </option>
                    @endforeach
                </select>
                @error('membre_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Sélection du tour (optionnel) --}}
            <div class="col-md-6">
                <label for="tour_id" class="form-label">Tour</label>
                <select
                    name="tour_id"
                    id="tour_id"
                    class="form-select @error('tour_id') is-invalid @enderror"
                >
                    <option value="">-- Sélectionner un tour (optionnel) --</option>
                    @foreach ($tours as $tour)
                        <option
                            value="{{ $tour->id }}"
                            {{ old('tour_id', $cotisation->tour_id) == $tour->id ? 'selected' : '' }}
                        >
                            Tour {{ $tour->numero_tour }}
                        </option>
                    @endforeach
                </select>
                @error('tour_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Boutons d’action --}}
            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('cotisations.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
