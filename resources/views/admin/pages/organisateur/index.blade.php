@extends('admin.app')

@section('contenu')
<h1>Liste des organisateurs</h1>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="mb-3">
    <a href="{{ route('organisateurs.create') }}" class="btn btn-primary btn-sm">
        + Ajouter un organisateur
    </a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Téléphone</th>
            <th>CNI</th>
            <th>Adresse</th>
            <th class="text-end">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($organisateurs as $org)
            <tr>
                <td>{{ $org->nom }}</td>
                <td>{{ $org->prenom }}</td>
                <td>{{ $org->telephone }}</td>
                <td>{{ $org->cni }}</td>
                <td>{{ $org->adresse }}</td>
                <td class="text-end">
                    <a href="{{ route('organisateurs.show', $org) }}" class="btn btn-sm btn-info">
                        Détails
                    </a>
                    <a href="{{ route('organisateurs.edit', $org) }}" class="btn btn-sm btn-warning">
                        Éditer
                    </a>
                    <form action="{{ route('organisateurs.destroy', $org) }}"
                          method="POST"
                          class="d-inline"
                          onsubmit="return confirm('Supprimer cet organisateur ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">
                            Supprimer
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">Aucun organisateur pour le moment.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection
