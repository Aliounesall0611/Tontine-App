@extends('layouts.app')

@section('title', 'Détails de l\'organisateur')
@section('page-title', 'Détails de l\'organisateur')
@section('page-subtitle', $organisateur->prenom . ' ' . $organisateur->nom)

@section('content')
<div class="row g-4">
    <!-- Colonne gauche : Informations personnelles -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-info text-white">
                <i class="fas fa-user-tie me-2"></i> Informations personnelles
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex p-4">
                        <i class="fas fa-user-tie fa-4x text-primary"></i>
                    </div>
                    <h5 class="mt-3">{{ $organisateur->prenom }} {{ $organisateur->nom }}</h5>
                    <p class="text-muted">Organisateur</p>
                </div>
                <hr>
                <dl class="row">
                    <dt class="col-sm-5">Email</dt>
                    <dd class="col-sm-7">
                        @if($organisateur->user)
                            {{ $organisateur->user->email }}
                        @else
                            <span class="text-muted">N/A</span>
                            <span class="badge bg-warning ms-1">Sans compte</span>
                        @endif
                    </dd>

                    <dt class="col-sm-5">Téléphone</dt>
                    <dd class="col-sm-7">{{ $organisateur->telephone ?? '-' }}</dd>

                    <dt class="col-sm-5">Adresse</dt>
                    <dd class="col-sm-7">{{ $organisateur->adresse ?? '-' }}</dd>

                    <dt class="col-sm-5">CNI</dt>
                    <dd class="col-sm-7">{{ $organisateur->cni ?? '-' }}</dd>

                    <dt class="col-sm-5">Date de naissance</dt>
                    <dd class="col-sm-7">{{ $organisateur->date_naissance ? \Carbon\Carbon::parse($organisateur->date_naissance)->format('d/m/Y') : '-' }}</dd>

                    <dt class="col-sm-5">Inscription</dt>
                    <dd class="col-sm-7">{{ $organisateur->created_at->format('d/m/Y H:i') }}</dd>

                    <dt class="col-sm-5">Dernière modification</dt>
                    <dd class="col-sm-7">{{ $organisateur->updated_at->format('d/m/Y H:i') }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <!-- Colonne droite -->
    <div class="col-md-8">
        <!-- Statistiques -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card stat-card primary">
                    <div class="card-body">
                        <div class="stat-icon"><i class="fas fa-hand-holding-usd"></i></div>
                        <div class="stat-number">{{ $organisateur->tontines()->count() }}</div>
                        <div class="stat-label">Tontines créées</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card success">
                    <div class="card-body">
                        <div class="stat-icon"><i class="fas fa-users"></i></div>
                        <div class="stat-number">{{ $organisateur->membres()->count() }}</div>
                        <div class="stat-label">Membres gérés</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card info">
                    <div class="card-body">
                        <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
                        @php
                            $totalCotisations = $organisateur->tontines()
                                ->with('cotisations')
                                ->get()
                                ->sum(function($t) {
                                    return $t->cotisations->sum('montant');
                                });
                        @endphp
                        <div class="stat-number">{{ number_format($totalCotisations, 0, ',', ' ') }}</div>
                        <div class="stat-label">Total cotisations (FCFA)</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Liste des tontines -->
        <div class="card">
            <div class="card-header bg-success text-white">
                <i class="fas fa-hand-holding-usd me-2"></i> Tontines gérées
                <span class="badge bg-light text-dark ms-2">{{ $organisateur->tontines()->count() }}</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nom</th>
                                <th>Montant</th>
                                <th>Membres</th>
                                <th>Date début</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($organisateur->tontines as $index => $tontine)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $tontine->nom }}</strong></td>
                                <td>{{ number_format($tontine->montant_base, 0, ',', ' ') }} FCFA</td>
                                <td>
                                    <span class="badge bg-primary">{{ $tontine->membres()->count() }}</span>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($tontine->date_debut)->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge bg-success">Active</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="fas fa-hand-holding-usd fa-2x d-block mb-2"></i>
                                    Aucune tontine créée
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Derniers membres -->
        <div class="card mt-4">
            <div class="card-header bg-warning text-white">
                <i class="fas fa-users me-2"></i> Derniers membres ajoutés
                <span class="badge bg-light text-dark ms-2">{{ $organisateur->membres()->count() }}</span>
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
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($organisateur->membres->take(5) as $index => $membre)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $membre->prenom }} {{ $membre->nom }}</td>
                                <td>{{ $membre->email }}</td>
                                <td>{{ $membre->telephone ?? '-' }}</td>
                                <td>{{ $membre->created_at->format('d/m/Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="fas fa-users fa-2x d-block mb-2"></i>
                                    Aucun membre ajouté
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
    <a href="{{ route('admin.organisateurs.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i> Retour à la liste
    </a>
    <a href="{{ route('admin.organisateurs.edit', $organisateur) }}" class="btn btn-primary">
        <i class="fas fa-edit me-1"></i> Modifier
    </a>
</div>

<style>
.stat-card {
    border: none;
    border-radius: 12px;
    color: #fff;
    padding: 0;
    overflow: hidden;
}

.stat-card.primary { background: linear-gradient(135deg, #2c3e50, #3498db); }
.stat-card.success { background: linear-gradient(135deg, #27ae60, #2ecc71); }
.stat-card.info { background: linear-gradient(135deg, #2980b9, #3498db); }

.stat-card .card-body {
    padding: 20px;
    position: relative;
}

.stat-card .stat-icon {
    position: absolute;
    right: 15px;
    top: 15px;
    font-size: 28px;
    opacity: 0.3;
}

.stat-card .stat-number {
    font-size: 28px;
    font-weight: 700;
}

.stat-card .stat-label {
    font-size: 14px;
    opacity: 0.9;
}
</style>
@endsection
