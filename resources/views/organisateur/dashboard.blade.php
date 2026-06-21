@extends('layouts.app')

@section('title', 'Tableau de bord - Organisateur')
@section('page-title', 'Tableau de bord')
@section('page-subtitle', 'Vue d\'ensemble de vos activités')

@section('content')
<div class="row g-4">
    <!-- Stats Cards -->
    <div class="col-md-3 col-sm-6">
        <div class="stat-card primary">
            <div class="stat-icon"><i class="fas fa-hand-holding-usd"></i></div>
            <div class="stat-number">{{ $stats['total_tontines'] ?? 0 }}</div>
            <div class="stat-label">Mes tontines</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card success">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div class="stat-number">{{ $stats['total_membres'] ?? 0 }}</div>
            <div class="stat-label">Mes membres</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card info">
            <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
            <div class="stat-number">{{ number_format($stats['total_cotisations'] ?? 0, 0, ',', ' ') }}</div>
            <div class="stat-label">Total cotisations</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card warning">
            <div class="stat-icon"><i class="fas fa-clock"></i></div>
            <div class="stat-number">{{ $stats['tontines_recentes']->count() ?? 0 }}</div>
            <div class="stat-label">Tontines récentes</div>
        </div>
    </div>
</div>

<div class="row g-4 mt-2">
    <!-- Dernières tontines -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Mes dernières tontines</span>
                <a href="{{ route('organisateur.tontines.index') }}" class="btn btn-sm btn-primary">Voir tout</a>
            </div>
            <div class="card-body p-0">
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Membres</th>
                                <th>Montant</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stats['tontines_recentes'] as $tontine)
                            <tr>
                                <td>{{ $tontine->nom }}</td>
                                <td>
                                    <span class="badge badge-primary">{{ $tontine->membres()->count() }}</span>
                                </td>
                                <td>{{ number_format($tontine->montant_base, 0, ',', ' ') }} FCFA</td>
                                <td>{{ \Carbon\Carbon::parse($tontine->date_debut)->format('d/m/Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Aucune tontine créée</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Derniers membres -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Mes derniers membres</span>
                <a href="{{ route('organisateur.membres.index') }}" class="btn btn-sm btn-primary">Voir tout</a>
            </div>
            <div class="card-body p-0">
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Téléphone</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stats['membres_recents'] as $membre)
                            <tr>
                                <td>{{ $membre->prenom }} {{ $membre->nom }}</td>
                                <td>{{ $membre->email }}</td>
                                <td>{{ $membre->telephone }}</td>
                                <td>{{ $membre->created_at->format('d/m/Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Aucun membre enregistré</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
