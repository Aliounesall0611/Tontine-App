@extends('admin.app')

@section('titre', 'Liste des membres')

@section('contenu')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center pt-3 pb-2 mb-4 border-bottom">
    <div>
        <h1 class="h2 mb-1">Liste des membres</h1>
        <p class="text-muted mb-0">Gérez les membres de toutes vos tontines depuis un tableau clair.</p>
    </div>
    <a href="{{ route('membres.create') }}" class="btn btn-primary btn-sm mt-3 mt-md-0">
        <i class="fas fa-plus-circle me-1"></i> Ajouter un membre
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
    </div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        @if($membres->count())
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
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
                                <td class="fw-semibold">{{ $membre->nom }}</td>
                                <td>{{ $membre->prenom }}</td>
                                <td>{{ $membre->telephone }}</td>
                                <td>{{ $membre->cni }}</td>
                                <td>{{ $membre->tontine?->nom ?? '—' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('membres.show', $membre) }}" class="btn btn-sm btn-outline-primary me-1">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('membres.edit', $membre) }}" class="btn btn-sm btn-outline-warning me-1">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                    <form action="{{ route('membres.destroy', $membre) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Supprimer ce membre ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">
                                            <i class="fas fa-trash"></i>
                                        </button>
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
    <div class="mt-3 d-flex justify-content-end">
        {{ $membres->links() }}
    </div>
@endif
@endsection
