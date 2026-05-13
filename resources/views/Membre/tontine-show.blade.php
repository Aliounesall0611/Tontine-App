@extends('Membre.app')

@section('titre', 'Ma tontine')

@section('contenu')
<div class="pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Tontine : {{ $tontine->nom }}</h1>
</div>

<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="card h-100">
            <div class="card-header">
                Informations générales
            </div>
            <div class="card-body">
                <p class="mb-1"><strong>Organisateur :</strong>
                    {{ $tontine->organisateur?->nom ?? '—' }}
                </p>
                <p class="mb-1"><strong>Montant de base :</strong> {{ $tontine->montant_base }} FCFA</p>
                <p class="mb-1"><strong>Date de début :</strong> {{ $tontine->date_debut }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="card h-100">
            <div class="card-header">
                Prochain bénéficiaire
            </div>
            <div class="card-body">
                @if($prochainBeneficiaire)
                    <p class="mb-1">
                        <strong>{{ $prochainBeneficiaire->nom }} {{ $prochainBeneficiaire->prenom }}</strong>
                    </p>
                    <p class="mb-0">{{ $prochainBeneficiaire->telephone }}</p>
                @else
                    <p class="mb-0">Aucun bénéficiaire déterminé.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<hr>

<h3>Membres de la tontine</h3>
@if($tontine->membres->count())
    <ul>
        @foreach($tontine->membres as $m)
            <li>{{ $m->nom }} {{ $m->prenom }} ({{ $m->telephone }})</li>
        @endforeach
    </ul>
@else
    <p>Aucun membre pour cette tontine.</p>
@endif

<hr>

<h3>Tours</h3>
@if($tontine->tours->count())
    <div class="table-responsive small">
        <table class="table table-striped table-sm">
            <thead>
                <tr>
                    <th>Numéro</th>
                    <th>Date</th>
                    <th>Bénéficiaire</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tontine->tours as $tour)
                    <tr>
                        <td>{{ $tour->numero_tour }}</td>
                        <td>{{ $tour->date_tour }}</td>
                        <td>{{ $tour->beneficiaire?->nom }} {{ $tour->beneficiaire?->prenom }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <p>Aucun tour défini.</p>
@endif
@endsection
