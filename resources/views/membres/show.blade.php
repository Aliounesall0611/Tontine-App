@extends('admin.app')

@section('titre', 'Détails du membre')

@section('contenu')
<div class="pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Membre : {{ $membre->nom }} {{ $membre->prenom }}</h1>
</div>

<div class="mb-3">
    <p><strong>Email :</strong> {{ $membre->email }}</p>
    <p><strong>Téléphone :</strong> {{ $membre->telephone }}</p>
    <p><strong>CNI :</strong> {{ $membre->cni }}</p>
    <p><strong>Adresse :</strong> {{ $membre->adresse }}</p>
    <p><strong>Date de naissance :</strong> {{ $membre->date_naissance }}</p>

    {{-- Tontine du membre --}}
    <p><strong>Tontine :</strong>
        {{ $membre->tontine?->nom ?? '—' }}
    </p>
</div>

<hr>

<h3>Cotisations de ce membre</h3>

@if($membre->cotisations->count())
    <div class="table-responsive small">
        <table class="table table-striped table-sm">
            <thead>
                <tr>
                    <th>Date paiement</th>
                    <th>Montant</th>
                    <th>Tontine</th>
                    <th>Tour</th>
                </tr>
            </thead>
            <tbody>
                @foreach($membre->cotisations as $cotisation)
                    <tr>
                        <td>{{ $cotisation->date_paiement }}</td>
                        <td>{{ $cotisation->montant }}</td>
                        <td>{{ $cotisation->tontine->nom ?? '-' }}</td>
                        <td>
                            @if($cotisation->tour)
                                Tour {{ $cotisation->tour->numero_tour }}
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <p>Aucune cotisation pour ce membre.</p>
@endif

<a href="{{ route('membres.index') }}" class="btn btn-secondary mt-3">Retour à la liste</a>
@endsection
