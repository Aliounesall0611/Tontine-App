@extends('layouts.app')

@section('title', 'Ma tontine')
@section('page-title', 'Ma tontine')
@section('page-subtitle', 'Détails de ma participation')

@section('content')
@if($tontines->isEmpty())
    <div class="alert alert-info text-center py-5">
        <i class="fas fa-info-circle fa-3x d-block mb-3"></i>
        <h5>Vous n'êtes inscrit à aucune tontine pour le moment.</h5>
        <p class="text-muted">Contactez votre organisateur pour être ajouté à une tontine.</p>
    </div>
@else
    @foreach($tontines as $tontine)
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-hand-holding-usd me-2"></i> {{ $tontine->nom }}</h5>
        </div>
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-4">
                    <dl class="row">
                        <dt class="col-sm-6">Montant</dt>
                        <dd class="col-sm-6">{{ number_format($tontine->montant_base, 0, ',', ' ') }} FCFA</dd>

                        <dt class="col-sm-6">Date début</dt>
                        <dd class="col-sm-6">{{ \Carbon\Carbon::parse($tontine->date_debut)->format('d/m/Y') }}</dd>

                        <dt class="col-sm-6">Total participants</dt>
                        <dd class="col-sm-6">{{ $tontine->membres->count() }}</dd>

                        <dt class="col-sm-6">Organisateur</dt>
                        <dd class="col-sm-6">{{ $tontine->organisateur->user->name ?? 'N/A' }}</dd>
                    </dl>
                </div>
                <div class="col-md-8">
                    <h6 class="mb-3"><i class="fas fa-money-bill-wave me-2"></i> Mes cotisations</h6>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Tour</th>
                                    <th>Montant</th>
                                    <th>Statut</th>
                                    <th>Date paiement</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $cotisations = $tontine->tours->flatMap(function($tour) use ($membre) {
                                        return $tour->cotisations->where('membre_id', $membre->id);
                                    });
                                @endphp
                                @forelse($cotisations as $cotisation)
                                <tr>
                                    <td><span class="badge bg-secondary">#{{ $cotisation->tour->numero_tour }}</span></td>
                                    <td>{{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA</td>
                                    <td>
                                        @if($cotisation->est_paye)
                                            <span class="badge bg-success">Payé</span>
                                        @else
                                            <span class="badge bg-warning">En attente</span>
                                        @endif
                                    </td>
                                    <td>{{ $cotisation->date_paiement ? \Carbon\Carbon::parse($cotisation->date_paiement)->format('d/m/Y') : '-' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">
                                        Aucune cotisation pour cette tontine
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
    @endforeach
@endif

<div class="mt-4">
    <a href="{{ route('membre.dashboard') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i> Retour
    </a>
</div>

<style>
.table-responsive {
    overflow-x: auto;
}

.table {
    margin-bottom: 0;
}

.table thead th {
    background: #f8f9fa;
    border-bottom: 2px solid #e9ecef;
    font-weight: 600;
    color: #2c3e50;
    padding: 10px 14px;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.table tbody td {
    padding: 10px 14px;
    vertical-align: middle;
    border-bottom: 1px solid #f1f3f5;
}

.table tbody tr:hover {
    background: #f8f9fa;
}

.card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    margin-bottom: 24px;
}

.card-header {
    background: transparent;
    border-bottom: 1px solid #e9ecef;
    padding: 16px 24px;
    font-weight: 600;
}

.badge {
    padding: 5px 12px;
    font-weight: 500;
    border-radius: 20px;
}
</style>
@endsection
