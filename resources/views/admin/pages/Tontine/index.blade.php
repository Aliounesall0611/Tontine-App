@extends('admin.app') {{-- ou app selon ton layout --}}

@section('contenu')
<h1>{{ $title ?? 'Liste des tontines' }}</h1>

<div class="mb-3">
    <a href="{{ route('tontines.create') }}" class="btn btn-primary btn-sm">
        + Créer une tontine
    </a>
</div>

<table class="table">
  <thead>
    <tr>
      <th scope="col">Nom</th>
      <th scope="col">Date de début</th>
      <th scope="col">Montant de base</th>
      <th scope="col">Nombre de participation</th>
      <th scope="col">Organisateur</th>
      <th scope="col" class="text-end">Actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($tontines as $item)
        <tr>
            <td>{{ $item->nom }}</td>
            <td>{{ $item->date_debut }}</td>

            @if($item->montant_base < 0)
                <td class="bg-danger text-white">Montant incorrect</td>
            @elseif ($item->montant_base > 0 && $item->montant_base < 1000)
                <td class="bg-warning">{{ $item->montant_base }} FCFA</td>
            @else
                <td class="bg-success text-white">{{ $item->montant_base }} FCFA</td>
            @endif

            <td>{{ $item->nbre_personne }}</td>

            <td>
                @if($item->organisateur)
                    {{ $item->organisateur->nom }} {{ $item->organisateur->prenom }}
                @else
                    -
                @endif
            </td>

            <td class="text-end">
                {{-- Détails --}}
                <a href="{{ route('tontines.show', $item) }}" class="btn btn-sm btn-info">
                    Détails
                </a>

                {{-- Éditer --}}
                <a href="{{ route('tontines.edit', $item) }}" class="btn btn-sm btn-warning">
                    Éditer
                </a>

                {{-- Supprimer --}}
                <form action="{{ route('tontines.destroy', $item) }}"
                      method="POST"
                      class="d-inline"
                      onsubmit="return confirm('Supprimer cette tontine ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">
                        Supprimer
                    </button>
                </form>
            </td>
        </tr>
    @endforeach
  </tbody>
</table>
@endsection
