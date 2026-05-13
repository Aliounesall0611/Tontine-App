@extends('admin.app')

@section('titre', 'Liste des cotisations')

@section('contenu')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center pt-3 pb-2 mb-4 border-bottom">
    <div>
        <h1 class="h2 mb-1">Liste des cotisations</h1>
        <p class="text-muted mb-0">Gérez toutes les cotisations de vos tontines.</p>
    </div>
    <a href="{{ route('cotisations.create') }}" class="btn btn-primary mt-3 mt-md-0">+ Nouvelle cotisation</a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
    <div class="card-body p-0">
        @if($cotisations->count())
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Membre</th>
                            <th>Tontine</th>
                            <th>Tour</th>
                            <th>Montant</th>
                            <th>Date paiement</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cotisations as $cotisation)
                            <tr>
                                <td>{{ $cotisation->membre->nom ?? '—' }} {{ $cotisation->membre->prenom ?? '' }}</td>
                                <td>{{ $cotisation->tontine->nom ?? '—' }}</td>
                                <td>
                                    @if($cotisation->tour)
                                        Tour {{ $cotisation->tour->numero_tour }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA</td>
                                <td>{{ $cotisation->date_paiement }}</td>
                                <td class="text-end">
                                    <a href="{{ route('cotisations.show', $cotisation) }}" class="btn btn-sm btn-info me-1">Détails</a>
                                    <a href="{{ route('cotisations.edit', $cotisation) }}" class="btn btn-sm btn-warning me-1">Éditer</a>
                                    <form action="{{ route('cotisations.destroy', $cotisation) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette cotisation ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" type="submit">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-4 text-muted">Aucune cotisation pour le moment.</div>
        @endif
    </div>
</div>

@if($cotisations->hasPages())
    <div class="mt-3">{{ $cotisations->links() }}</div>
@endif
@endsection
