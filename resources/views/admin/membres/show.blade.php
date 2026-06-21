@extends('layouts.app')

@section('title', 'Détails du membre')
@section('page-title', 'Détails du membre')
@section('page-subtitle', 'Informations complètes du membre')

@section('content')
<div class="row g-4">
    <!-- Informations personnelles -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-user me-2"></i> Informations personnelles
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="avatar-lg" style="width:80px;height:80px;border-radius:50%;background:#3498db;color:#fff;display:flex;align-items:center;justify-content:center;font-size:32px;margin:0 auto;">
                        {{ strtoupper(substr($membre->prenom, 0, 1) . substr($membre->nom, 0, 1)) }}
                    </div>
                    <h5 class="mt-3">{{ $membre->prenom }} {{ $membre->nom }}</h5>
                </div>
                <hr>
                <dl class="row">
                    <dt class="col-sm-5">Email</dt>
                    <dd class="col-sm-7">{{ $membre->email }}</dd>

                    <dt class="col-sm-5">Téléphone</dt>
                    <dd class="col-sm-7">{{ $membre->telephone }}</dd>

                    <dt class="col-sm-5">Adresse</dt>
                    <dd class="col-sm-7">{{ $membre->adresse ?? 'Non renseignée' }}</dd>

                    <dt class="col-sm-5">Organisateur</dt>
                    <dd class="col-sm-7">{{ $membre->organisateur->user->name ?? 'N/A' }}</dd>

                    <dt class="col-sm-5">Date inscription</dt>
                    <dd class="col-sm-7">{{ $membre->created_at->format('d/m/Y H:i') }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <!-- Tontines -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-hand-holding-usd me-2"></i> Tontines du membre
            </div>
            <div class="card-body p-0">
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Montant</th>
                                <th>Date début</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($membre->tontines as $tontine)
                            <tr>
                                <td>{{ $tontine->nom }}</td>
                                <td>{{ number_format($tontine->montant_base, 0, ',', ' ') }} FCFA</td>
                                <td>{{ \Carbon\Carbon::parse($tontine->date_debut)->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge badge-success">Active</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">
                                    Aucune tontine
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Cotisations -->
        <div class="card mt-4">
            <div class="card-header">
                <i class="fas fa-money-bill-wave me-2"></i> Dernières cotisations
            </div>
            <div class="card-body p-0">
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Tontine</th>
                                <th>Tour</th>
                                <th>Montant</th>
                                <th>Statut</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($membre->cotisations->take(5) as $cotisation)
                            <tr>
                                <td>{{ $cotisation->tour->tontine->nom ?? 'N/A' }}</td>
                                <td>Tour n°{{ $cotisation->tour->numero ?? 'N/A' }}</td>
                                <td>{{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA</td>
                                <td>
                                    @if($cotisation->statut == 'paye')
                                        <span class="badge badge-success">Payé</span>
                                    @else
                                        <span class="badge badge-warning">En attente</span>
                                    @endif
                                </td>
                                <td>{{ $cotisation->date_paiement ? \Carbon\Carbon::parse($cotisation->date_paiement)->format('d/m/Y') : '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">
                                    Aucune cotisation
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
    <a href="{{ route('admin.membres.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i> Retour à la liste
    </a>
</div>
@endsection
