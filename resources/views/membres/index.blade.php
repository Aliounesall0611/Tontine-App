@extends('admin.app')

@section('titre', 'Liste des membres')

@section('contenu')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Liste des membres</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('membres.create') }}" class="btn btn-sm btn-primary">
            + Ajouter un membre
        </a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($membres->count())
    <div class="table-responsive small">
        <table class="table table-striped table-sm">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Téléphone</th>
                    <th>CNI</th>
                    <th>Tontine</th> {{-- nouvelle colonne --}}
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
                        <td>
                            {{ $membre->tontine?->nom ?? '—' }}
                        </td>
                        <td class="text-end">
                            <a href="{{ route('membres.show', $membre) }}" class="btn btn-sm btn-info">
                                Détails
                            </a>
                            <a href="{{ route('membres.edit', $membre) }}" class="btn btn-sm btn-warning">
                                Éditer
                            </a>
                            <form action="{{ route('membres.destroy', $membre) }}" method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Supprimer ce membre ?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" type="submit">
                                    Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $membres->links() }}
@else
    <p>Aucun membre pour le moment.</p>
@endif
@endsection
