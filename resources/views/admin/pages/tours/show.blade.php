@extends('admin.app')

@section('contenu')
<div class="pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Détail du tour n°{{ $tour->numero_tour }}</h1>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header">
                Informations sur le tour
            </div>
            <div class="card-body">
                <p><strong>Numéro du tour :</strong> {{ $tour->numero_tour }}</p>
                <p><strong>Date du tour :</strong> {{ $tour->date_tour ?? 'Non définie' }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        {{-- Tontine liée --}}
        <div class="card mb-3">
            <div class="card-header">
                Tontine
            </div>
            <div class="card-body">
                @if($tour->tontine)
                    <p><strong>Nom :</strong> {{ $tour->tontine->nom }}</p>
                    <p><strong>Date de début :</strong> {{ $tour->tontine->date_debut }}</p>
                    <p><strong>Montant de base :</strong> {{ $tour->tontine->montant_base }} FCFA</p>
                    <a href="{{ route('tontines.show', $tour->tontine) }}" class="btn btn-sm btn-outline-primary">
                        Voir la tontine
                    </a>
                @else
                    <p>Aucune tontine associée.</p>
                @endif
            </div>
        </div>

        {{-- Bénéficiaire --}}
        <div class="card mb-3">
            <div class="card-header">
                Bénéficiaire
            </div>
            <div class="card-body">
                @if($tour->beneficiaire)
                    <p><strong>Nom :</strong> {{ $tour->beneficiaire->nom }} {{ $tour->beneficiaire->prenom }}</p>
                    <p><strong>Téléphone :</strong> {{ $tour->beneficiaire->telephone }}</p>
                    <p><strong>CNI :</strong> {{ $tour->beneficiaire->cni }}</p>
                @else
                    <p>Aucun bénéficiaire défini pour ce tour.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<a href="{{ route('tours.index') }}" class="btn btn-secondary mt-3">
    Retour à la liste des tours
</a>
@endsection
