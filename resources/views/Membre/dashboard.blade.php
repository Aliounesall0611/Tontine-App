@extends('Membre.app')

@section('titre', 'Mon espace membre')

@section('contenu')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center pt-3 pb-2 mb-4 border-bottom">
    <div>
        <h1 class="h2 mb-1">Mon tableau de bord</h1>
        <p class="text-muted mb-0">Bonjour, {{ $membre->nom }} {{ $membre->prenom }}.</p>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm h-100 bg-primary text-white">
            <div class="card-body">
                <h6 class="text-uppercase small mb-3 opacity-75">Total cotisé</h6>
                <h3 class="mb-0">{{ number_format($totalCotisations, 0, ',', ' ') }} FCFA</h3>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm h-100 bg-success text-white">
            <div class="card-body">
                <h6 class="text-uppercase small mb-3 opacity-75">Nombre de cotisations</h6>
                <h3 class="mb-0">{{ $nbCotisations }}</h3>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm h-100 bg-info text-white">
            <div class="card-body">
                <h6 class="text-uppercase small mb-3 opacity-75">Moyenne par cotisation</h6>
                <h3 class="mb-0">{{ number_format($moyenneCotisations, 0, ',', ' ') }} FCFA</h3>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm h-100 bg-warning text-white">
            <div class="card-body">
                <h6 class="text-uppercase small mb-3 opacity-75">Prochain tour</h6>
                @if($prochainTour)
                    <p class="mb-1"><strong>Tour {{ $prochainTour->numero_tour }}</strong></p>
                    <p class="mb-0">{{ $prochainTour->date_tour }}</p>
                @else
                    <p class="mb-0 text-muted">Aucun tour à venir</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0">Mes informations</h5>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-5 text-secondary">Email:</dt>
                    <dd class="col-7">{{ $membre->email }}</dd>

                    <dt class="col-5 text-secondary">Téléphone:</dt>
                    <dd class="col-7">{{ $membre->telephone }}</dd>

                    <dt class="col-5 text-secondary">CNI:</dt>
                    <dd class="col-7">{{ $membre->cni }}</dd>

                    <dt class="col-5 text-secondary">Adresse:</dt>
                    <dd class="col-7">{{ $membre->adresse ?? 'Non renseignée' }}</dd>

                    <dt class="col-5 text-secondary">Date de naissance:</dt>
                    <dd class="col-7">{{ $membre->date_naissance ?? 'Non renseignée' }}</dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0">Ma tontine</h5>
            </div>
            <div class="card-body">
                @if($tontine)
                    <p class="mb-2"><strong>Nom :</strong> {{ $tontine->nom }}</p>
                    <p class="mb-2"><strong>Montant de base :</strong> {{ $tontine->montant_base }} FCFA</p>
                    <p class="mb-0"><strong>Date de début :</strong> {{ $tontine->date_debut }}</p>
                @else
                    <p class="mb-0 text-muted">Vous n'êtes lié à aucune tontine pour le moment.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white border-0">
        <h5 class="mb-0">Mes cotisations récentes</h5>
    </div>
    <div class="card-body p-0">
        @if($cotisations->count())
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="align-middle">
                        <tr>
                            <th>Date paiement</th>
                            <th>Montant</th>
                            <th>Tour</th>
                            <th>Tontine</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cotisations as $cotisation)
                            <tr>
                                <td>{{ $cotisation->date_paiement }}</td>
                                <td>{{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA</td>
                                <td>
                                    @if($cotisation->tour)
                                        Tour {{ $cotisation->tour->numero_tour }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ $cotisation->tontine->nom ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-4 text-muted">Aucune cotisation enregistrée pour le moment.</div>
        @endif
    </div>
</div>
@endsection
