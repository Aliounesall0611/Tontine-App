@extends('admin.app')

@section('contenu')
<h1>{{ $title }}</h1>
<table class="table">
  <thead>
    <tr>
      <th scope="col">Nom</th>
      <th scope="col">Date de debut</th>
      <th scope="col">Montant de base</th>
      <th scope="col">Nombre de participation</th>
      <th scope="col">Organisateur</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($tontines as $item)
        <tr>
            <td>{{ $item['nom'] }}</td>
             <td>{{ $item['date_debut'] }}</td>
              @if($item['montant_base'] < 0)
                <td class="bg-danger">Montant incorrect</td>
                @elseif ($item['montant_base'] > 0 && $item['montant_base'] < 1000)
                    <td class="bg-warning">{{ $item['montant_base'] }}FCFA</td>
                 @else
                    <td class="bg-success">{{ $item['montant_base'] }}FCFA</td>
              @endif
              <td>{{ $item['nbre_personnes'] }}</td>


              <td>{{ $item['organisateur'] }}</td>


        </tr>
    @endforeach
  </tbody>
</table>

@endsection
