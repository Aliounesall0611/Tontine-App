@extends('Membre.app')

@section('titre', 'Mon espace membre')

@section('contenu')
<div class="pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Mon tableau de bord</h1>
    <p class="text-muted mb-0">
        Bonjour, {{ $membre->nom }} {{ $membre->prenom }}.
    </p>
</div>

{{-- ROW DE CARTES STATISTIQUES --}}
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card text-bg-primary h-100">
            <div class="card-body">
                <h6 class="card-title text-uppercase small mb-2">Total cotisé</h6>
                <h3 class="mb-0">{{ number_format($totalCotisations, 0, ',', ' ') }} FCFA</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card text-bg-success h-100">
            <div class="card-body">
                <h6 class="card-title text-uppercase small mb-2">Nombre de cotisations</h6>
                <h3 class="mb-0">{{ $nbCotisations }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card text-bg-info h-100">
            <div class="card-body">
                <h6 class="card-title text-uppercase small mb-2">Moyenne par cotisation</h6>
                <h3 class="mb-0">{{ number_format($moyenneCotisations, 0, ',', ' ') }} FCFA</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card text-bg-warning h-100">
            <div class="card-body">
                <h6 class="card-title text-uppercase small mb-2">Prochain tour</h6>
                @if($prochainTour)
                    <p class="mb-1"><strong>Tour {{ $prochainTour->numero_tour }}</strong></p>
                    <p class="mb-0">{{ $prochainTour->date_tour }}</p>
                @else
                    <p class="mb-0">Aucun tour à venir</p>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- INFOS PERSONNELLES --}}
<div class="row mb-4">
    <div class="col-lg-6 mb-3">
        <div class="card h-100">
            <div class="card-header">
                Mes informations
            </div>
            <div class="card-body">
                <p class="mb-1"><strong>Email :</strong> {{ $membre->email }}</p>
                <p class="mb-1"><strong>Téléphone :</strong> {{ $membre->telephone }}</p>
                <p class="mb-1"><strong>CNI :</strong> {{ $membre->cni }}</p>
                <p class="mb-1"><strong>Adresse :</strong> {{ $membre->adresse }}</p>
                <p class="mb-1"><strong>Date de naissance :</strong> {{ $membre->date_naissance }}</p>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-3" id="tontine">
        <div class="card h-100">
            <div class="card-header">
                Ma tontine
            </div>
            <div class="card-body">
                @if($tontine)
                    <p class="mb-1"><strong>Nom :</strong> {{ $tontine->nom }}</p>
                    <p class="mb-1"><strong>Montant de base :</strong> {{ $tontine->montant_base }} FCFA</p>
                    <p class="mb-1"><strong>Date de début :</strong> {{ $tontine->date_debut }}</p>
                @else
                    <p class="mb-0">Vous n'êtes lié à aucune tontine pour le moment.</p>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- TABLEAU DES COTISATIONS --}}
<hr id="cotisations">

<h3 class="mb-3">Mes cotisations</h3>

@if($cotisations->count())
    <div class="table-responsive small">
        <table class="table table-striped table-sm">
            <thead>
                <tr>
                    <th>Date paiement</th>
                    <th>Montant</th>
                    <th>Tour</th>
                    <th>Tontine</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cotisations as $cotisation)
                    <tr>
                        <td>{{ $cotisation->date_paiement }}</td>
                        <td>{{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA</td>
                        <td>
                            @if($cotisation->tour)
                                Tour {{ $cotisation->tour->numero_tour }}
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $cotisation->tontine->nom ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <p>Vous n'avez pas encore de cotisation.</p>
@endif
@endsection
