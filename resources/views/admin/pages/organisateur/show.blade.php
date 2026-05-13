@extends('admin.app')

@section('contenu')
<h1>Détails de l’organisateur</h1>

<div class="mb-3">
    <p><strong>Nom :</strong> {{ $organisateur->nom }}</p>
    <p><strong>Prénom :</strong> {{ $organisateur->prenom }}</p>
    <p><strong>Téléphone :</strong> {{ $organisateur->telephone }}</p>
    <p><strong>CNI :</strong> {{ $organisateur->cni }}</p>
    <p><strong>Adresse :</strong> {{ $organisateur->adresse }}</p>
    <p><strong>Date de naissance :</strong> {{ $organisateur->date_naissance }}</p>
</div>

<hr>

<h3>Tontines organisées</h3>
@if($organisateur->tontines->count())
    <ul>
        @foreach($organisateur->tontines as $tontine)
            <li>
                <a href="{{ route('tontines.show', $tontine) }}">
                    {{ $tontine->nom }} ({{ $tontine->date_debut }})
                </a>
            </li>
        @endforeach
    </ul>
@else
    <p>Aucune tontine pour cet organisateur.</p>
@endif

<a href="{{ route('organisateurs.index') }}" class="btn btn-secondary mt-3">
    Retour à la liste
</a>
@endsection
