@extends('admin.app')

@section('titre', 'Détail tontine')

@section('contenu')
<div class="pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Tontine : {{ $tontine->nom }}</h1>
</div>

<div class="mb-3">
    <p><strong>Organisateur :</strong>
        {{ $tontine->organisateur->nom ?? '-' }}
        {{ $tontine->organisateur->prenom ?? '' }}
    </p>
    <p><strong>Date de début :</strong> {{ $tontine->date_debut }}</p>
    <p><strong>Montant base :</strong> {{ $tontine->montant_base }}</p>
    <p><strong>Nombre de personnes :</strong> {{ $tontine->nbre_personne }}</p>
    <p><strong>Montant total :</strong> {{ $tontine->montant_total }}</p>
    <p><strong>Taux (%):</strong> {{ $tontine->taux }}</p>
    <p><strong>Montant du taux :</strong> {{ $tontine->montant_taux }}</p>
</div>

<hr>

<h3>Membres de la tontine</h3>
@if($tontine->membres->count())
    <ul>
        @foreach($tontine->membres as $membre)
            <li>
                {{ $membre->nom }} {{ $membre->prenom }}
                ({{ $membre->telephone }})
            </li>
        @endforeach
    </ul>
@else
    <p>Aucun membre inscrit pour le moment.</p>
@endif

{{-- Bloc prochain bénéficiaire --}}
<h3>Prochain bénéficiaire</h3>

@if($prochainBeneficiaire)
    <p>
        Le prochain bénéficiaire proposé est :
        <strong>{{ $prochainBeneficiaire->nom }} {{ $prochainBeneficiaire->prenom }}</strong>
        ({{ $prochainBeneficiaire->telephone }})
    </p>
@else
    <p>Aucun bénéficiaire trouvé (aucun membre dans la tontine).</p>
@endif

<hr>

<h3>Tours</h3>
@if($tontine->tours->count())
    <div class="table-responsive small">
        <table class="table table-striped table-sm">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Bénéficiaire</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tontine->tours as $tour)
                    <tr>
                        <td>{{ $tour->numero_tour }}</td>
                        <td>{{ $tour->date_tour }}</td>
                        <td>
                            @if($tour->beneficiaire)
                                {{ $tour->beneficiaire->nom }} {{ $tour->beneficiaire->prenom }}
                            @else
                                Non défini
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <p>Aucun tour défini pour l’instant.</p>
@endif

{{-- On ajoutera ici l’affichage du prochain bénéficiaire quand on codera la logique --}}

<a href="{{ route('tontines.index') }}" class="btn btn-secondary mt-3">Retour à la liste</a>
@endsection
