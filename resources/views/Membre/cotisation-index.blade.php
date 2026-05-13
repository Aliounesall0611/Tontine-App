@extends('Membre.app')

@section('titre', 'Mes cotisations')

@section('contenu')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center pt-3 pb-2 mb-4 border-bottom">
    <div>
        <h1 class="h2 mb-1">Historique de mes cotisations</h1>
        <p class="text-muted mb-0">{{ $membre->nom }} {{ $membre->prenom }}@if($tontine) – Tontine : {{ $tontine->nom }}@endif</p>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        @if($cotisations->count())
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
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
                                        —
                                    @endif
                                </td>
                                <td>{{ $cotisation->tontine->nom ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-4 text-muted">Vous n'avez pas encore de cotisation.</div>
        @endif
    </div>
</div>
@endsection
