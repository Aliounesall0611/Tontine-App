@extends('Membre.app')

@section('titre', 'Mes cotisations')

@section('contenu')
<div class="pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Historique de mes cotisations</h1>
    <p class="text-muted mb-0">
        {{ $membre->nom }} {{ $membre->prenom }}
        @if($tontine)
            – Tontine : {{ $tontine->nom }}
        @endif
    </p>
</div>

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
