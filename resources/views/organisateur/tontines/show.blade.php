@extends('layouts.app')

@section('title', 'Détails de la tontine')
@section('page-title', 'Détails de la tontine')
@section('page-subtitle', $tontine->nom)

@section('content')
<div class="row g-4">
    <!-- Informations -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-info-circle me-2"></i> Informations
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-6">Nom</dt>
                    <dd class="col-sm-6">{{ $tontine->nom }}</dd>

                    <dt class="col-sm-6">Montant base</dt>
                    <dd class="col-sm-6">{{ number_format($tontine->montant_base, 0, ',', ' ') }} FCFA</dd>

                    <dt class="col-sm-6">Montant total</dt>
                    <dd class="col-sm-6">{{ number_format($tontine->montant_total, 0, ',', ' ') }} FCFA</dd>

                    <dt class="col-sm-6">Nombre de personnes</dt>
                    <dd class="col-sm-6">{{ $tontine->nbre_personne }}</dd>

                    <dt class="col-sm-6">Taux</dt>
                    <dd class="col-sm-6">{{ $tontine->taux }}%</dd>

                    <dt class="col-sm-6">Date début</dt>
                    <dd class="col-sm-6">{{ \Carbon\Carbon::parse($tontine->date_debut)->format('d/m/Y') }}</dd>

                    <dt class="col-sm-6">Membres</dt>
                    <dd class="col-sm-6">
                        <span class="badge badge-primary">{{ $tontine->membres->count() }}</span>
                    </dd>

                    <dt class="col-sm-6">Tours</dt>
                    <dd class="col-sm-6">
                        <span class="badge badge-info">{{ $tontine->tours->count() }}</span>
                    </dd>
                </dl>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <i class="fas fa-users me-2"></i> Membres
            </div>
            <div class="card-body p-0">
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tontine->membres as $membre)
                            <tr>
                                <td>{{ $membre->prenom }} {{ $membre->nom }}</td>
                                <td>{{ $membre->email }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted py-3">
                                    Aucun membre
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Tours et cotisations -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-calendar-alt me-2"></i> Tours</span>
                <a href="{{ route('organisateur.tours.create', $tontine) }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus me-1"></i> Nouveau tour
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>N°</th>
                                <th>Date</th>
                                <th>Montant</th>
                                <th>Payé</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tontine->tours as $tour)
                            @php
                                $total = $tour->cotisations->count();
                                $paye = $tour->cotisations->where('statut', 'paye')->count();
                            @endphp
                            <tr>
                                <td><strong>#{{ $tour->numero }}</strong></td>
                                <td>{{ \Carbon\Carbon::parse($tour->date)->format('d/m/Y') }}</td>
                                <td>{{ number_format($tour->montant, 0, ',', ' ') }} FCFA</td>
                                <td>
                                    <span class="badge badge-success">{{ $paye }}/{{ $total }}</span>
                                </td>
                                <td>
                                    @if($tour->statut == 'ouvert')
                                        <span class="badge badge-success">Ouvert</span>
                                    @else
                                        <span class="badge badge-secondary">Fermé</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('organisateur.tours.show', [$tontine, $tour]) }}"
                                           class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('organisateur.cotisations.index', $tontine) }}"
                                           class="btn btn-sm btn-success">
                                            <i class="fas fa-money-bill-wave"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">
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
    <a href="{{ route('organisateur.tontines.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i> Retour
    </a>
</div>
@endsection
