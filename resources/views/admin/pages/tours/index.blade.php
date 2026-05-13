@extends('admin.app')

@section('contenu')
<h1>Liste des tours</h1>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="mb-3">
    <a href="{{ route('tours.create') }}" class="btn btn-primary btn-sm">
        + Nouveau tour
    </a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>Tontine</th>
            <th>Numéro de tour</th>
            <th>Date</th>
            <th>Bénéficiaire</th>
            <th class="text-end">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($tours as $tour)
            <tr>
                <td>{{ $tour->tontine->nom ?? '-' }}</td>
                <td>{{ $tour->numero_tour }}</td>
                <td>{{ $tour->date_tour }}</td>
                <td>
                    @if($tour->beneficiaire)
                        {{ $tour->beneficiaire->nom }} {{ $tour->beneficiaire->prenom }}
                    @else
                        Non défini
                    @endif
                </td>
                <td class="text-end">
                    <a href="{{ route('tours.edit', $tour) }}" class="btn btn-sm btn-warning">
                        Éditer
                    </a>
                    <form action="{{ route('tours.destroy', $tour) }}"
                          method="POST"
                          class="d-inline"
                          onsubmit="return confirm('Supprimer ce tour ?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" type="submit">
                            Supprimer
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Aucun tour pour le moment.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection
