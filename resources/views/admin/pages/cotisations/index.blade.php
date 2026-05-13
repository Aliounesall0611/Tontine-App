@extends('admin.app')

@section('contenu')
<h1>Liste des cotisations</h1>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="mb-3">
    <a href="{{ route('cotisations.create') }}" class="btn btn-primary btn-sm">
        + Nouvelle cotisation
    </a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>Membre</th>
            <th>Tontine</th>
            <th>Tour</th>
            <th>Montant</th>
            <th>Date paiement</th>
        </tr>
    </thead>
    <tbody>
        @forelse($cotisations as $cotisation)
            <tr>
                <td>{{ $cotisation->membre->nom ?? '-' }} {{ $cotisation->membre->prenom ?? '' }}</td>
                <td>{{ $cotisation->tontine->nom ?? '-' }}</td>
                <td>
                    @if($cotisation->tour)
                        Tour {{ $cotisation->tour->numero_tour }}
                    @else
                        -
                    @endif
                </td>
                <td>{{ $cotisation->montant }}</td>
                <td>{{ $cotisation->date_paiement }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Aucune cotisation pour le moment.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection
