@extends('Membre.app')

@section('titre', 'Ma tontine')

@section('contenu')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center pt-3 pb-2 mb-4 border-bottom">
    <div>
        <h1 class="h2 mb-1">Tontine : {{ $tontine->nom }}</h1>
        <p class="text-muted mb-0">Détails de la tontine, membres et tours.</p>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0">Informations générales</h5>
            </div>
            <div class="card-body">
                <p class="mb-2"><strong>Organisateur :</strong> {{ $tontine->organisateur?->nom ?? '—' }}</p>
                <p class="mb-2"><strong>Montant de base :</strong> {{ number_format($tontine->montant_base, 0, ',', ' ') }} FCFA</p>
                <p class="mb-0"><strong>Date de début :</strong> {{ $tontine->date_debut }}</p>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0">Prochain bénéficiaire</h5>
            </div>
            <div class="card-body">
                @if($prochainBeneficiaire)
                    <p class="mb-2"><strong>{{ $prochainBeneficiaire->nom }} {{ $prochainBeneficiaire->prenom }}</strong></p>
                    <p class="mb-0">{{ $prochainBeneficiaire->telephone }}</p>
                @else
                    <p class="mb-0 text-muted">Aucun bénéficiaire déterminé.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0">Membres de la tontine</h5>
            </div>
            <div class="card-body">
                @if($tontine->membres->count())
                    <ul class="list-group list-group-flush">
                        @foreach($tontine->membres as $m)
                            <li class="list-group-item px-0 py-2">
                                <strong>{{ $m->nom }} {{ $m->prenom }}</strong>
                                <div class="text-muted small">{{ $m->telephone }}</div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="mb-0 text-muted">Aucun membre pour cette tontine.</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0">Tours</h5>
            </div>
            <div class="card-body p-0">
                @if($tontine->tours->count())
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Numéro</th>
                                    <th>Date</th>
                                    <th>Bénéficiaire</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tontine->tours as $tour)
                                    <tr>
                                        <td>{{ $tour->numero_tour }}</td>
                                        <td>{{ $tour->date_tour }}</td>
                                        <td>{{ $tour->beneficiaire?->nom }} {{ $tour->beneficiaire?->prenom }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-4 text-muted">Aucun tour défini.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
