@extends('layouts.app')

@section('title', 'Détails de la tontine')
@section('page-title', 'Détails de la tontine')
@section('page-subtitle', $tontine->nom ?? '')

@section('content')
<div class="row g-4">
    <!-- Colonne gauche : Informations -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-info-circle me-2"></i> Informations
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex p-4">
                        <i class="fas fa-hand-holding-usd fa-3x text-primary"></i>
                    </div>
                    <h5 class="mt-3">{{ $tontine->nom }}</h5>
                </div>
                <hr>
                <dl class="row">
                    <dt class="col-sm-5">Organisateur</dt>
                    <dd class="col-sm-7">
                        @if($tontine->organisateur && $tontine->organisateur->user)
                            <strong>{{ $tontine->organisateur->user->name }}</strong>
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </dd>

                    <dt class="col-sm-5">Montant base</dt>
                    <dd class="col-sm-7"><strong>{{ number_format($tontine->montant_base, 0, ',', ' ') }} FCFA</strong></dd>

                    <dt class="col-sm-5">Montant total</dt>
                    <dd class="col-sm-7"><strong>{{ number_format($tontine->montant_total, 0, ',', ' ') }} FCFA</strong></dd>

                    <dt class="col-sm-5">Nombre de personnes</dt>
                    <dd class="col-sm-7"><span class="badge bg-primary">{{ $tontine->nbre_personne }}</span></dd>

                    <dt class="col-sm-5">Taux d'intérêt</dt>
                    <dd class="col-sm-7"><span class="badge bg-warning">{{ $tontine->taux }}%</span></dd>

                    <dt class="col-sm-5">Date début</dt>
                    <dd class="col-sm-7">{{ \Carbon\Carbon::parse($tontine->date_debut)->format('d/m/Y') }}</dd>

                    <dt class="col-sm-5">Membres</dt>
                    <dd class="col-sm-7">
                        <span class="badge bg-success">{{ $tontine->membres->count() }}</span>
                    </dd>

                    <dt class="col-sm-5">Tours</dt>
                    <dd class="col-sm-7">
                        <span class="badge bg-info">{{ $tontine->tours->count() }}</span>
                    </dd>
                </dl>
            </div>
        </div>
    </div>

    <!-- Colonne droite : Membres et Tours -->
    <div class="col-md-8">
        <!-- Membres -->
        <div class="card">
            <div class="card-header bg-success text-white">
                <i class="fas fa-users me-2"></i> Membres participants
                <span class="badge bg-light text-dark ms-2">{{ $tontine->membres->count() }}</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Téléphone</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tontine->membres as $index => $membre)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $membre->prenom }} {{ $membre->nom }}</strong></td>
                                <td>{{ $membre->email }}</td>
                                <td>{{ $membre->telephone ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    <i class="fas fa-users fa-2x d-block mb-2"></i>
                                    Aucun membre inscrit
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Tours -->
        <div class="card mt-4">
            <div class="card-header bg-info text-white">
                <i class="fas fa-calendar-alt me-2"></i> Tours de la tontine
                <span class="badge bg-light text-dark ms-2">{{ $tontine->tours->count() }}</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>N°</th>
                                <th>Date</th>
                                <th>Montant</th>
                                <th>Payé</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tontine->tours as $tour)
                            @php
                                $total = $tour->cotisations->count();
                                $paye = $tour->cotisations->where('statut', 'paye')->count();
                            @endphp
                            <tr>
                                <td><span class="badge bg-secondary">#{{ $tour->numero }}</span></td>
                                <td>{{ \Carbon\Carbon::parse($tour->date)->format('d/m/Y') }}</td>
                                <td>{{ number_format($tour->montant, 0, ',', ' ') }} FCFA</td>
                                <td>
                                    <span class="badge bg-success">{{ $paye }}/{{ $total }}</span>
                                </td>
                                <td>
                                    @if($tour->statut == 'ouvert')
                                        <span class="badge bg-success">Ouvert</span>
                                    @else
                                        <span class="badge bg-secondary">Fermé</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="fas fa-calendar-alt fa-2x d-block mb-2"></i>
                                    Aucun tour créé
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <a href="{{ route('admin.tontines.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i> Retour à la liste
    </a>
</div>
@endsection
