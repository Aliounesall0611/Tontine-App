@extends('admin.app')

@section('titre', 'Liste des membres')

@section('contenu')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center pt-3 pb-2 mb-4 border-bottom">
    <div>
        <h1 class="h2 mb-1">Liste des membres</h1>
        <p class="text-muted mb-0">Gérez les membres de toutes vos tontines depuis un tableau clair.</p>
    </div>
    <a href="{{ route('membres.create') }}" class="btn btn-primary mt-3 mt-md-0">+ Ajouter un membre</a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
    <div class="card-body p-0">
        @if($membres->count())
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Téléphone</th>
                            <th>CNI</th>
                            <th>Tontine</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($membres as $membre)
                            <tr>
                                <td>{{ $membre->nom }}</td>
                                <td>{{ $membre->prenom }}</td>
                                <td>{{ $membre->telephone }}</td>
                                <td>{{ $membre->cni }}</td>
                                <td>{{ $membre->tontine?->nom ?? '—' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('membres.show', $membre) }}" class="btn btn-sm btn-info me-1">Détails</a>
                                    <a href="{{ route('membres.edit', $membre) }}" class="btn btn-sm btn-warning me-1">Éditer</a>
                                    <form action="{{ route('membres.destroy', $membre) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce membre ?');">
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
            <div class="p-4 text-muted">Aucun membre pour le moment.</div>
        @endif
    </div>
</div>

@if($membres->hasPages())
    <div class="mt-3">{{ $membres->links() }}</div>
@endif
@endsection
