@extends('layouts.app')

@section('title', 'Détails du membre')
@section('page-title', 'Détails du membre')
@section('page-subtitle', $membre->prenom . ' ' . $membre->nom)

@section('content')
<div class="row g-4">
    <!-- Colonne gauche : Informations personnelles -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-info text-white">
                <i class="fas fa-user me-2"></i> Informations personnelles
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex p-4">
                        <i class="fas fa-user fa-4x text-primary"></i>
                    </div>
                    <h5 class="mt-3">{{ $membre->prenom }} {{ $membre->nom }}</h5>
                    <p class="text-muted">Membre</p>
                </div>
                <hr>
                <dl class="row">
                    <dt class="col-sm-5">Email</dt>
                    <dd class="col-sm-7">{{ $membre->email }}</dd>

                    <dt class="col-sm-5">Téléphone</dt>
                    <dd class="col-sm-7">{{ $membre->telephone ?? '-' }}</dd>

                    <dt class="col-sm-5">Adresse</dt>
                    <dd class="col-sm-7">{{ $membre->adresse ?? '-' }}</dd>

                    <dt class="col-sm-5">CNI</dt>
                    <dd class="col-sm-7">{{ $membre->cni ?? '-' }}</dd>

                    <dt class="col-sm-5">Organisateur</dt>
                    <dd class="col-sm-7">
                        @if($membre->organisateur && $membre->organisateur->user)
                            {{ $membre->organisateur->user->name }}
                        @else
                            N/A
                        @endif
                    </dd>

                    <dt class="col-sm-5">Inscription</dt>
                    <dd class="col-sm-7">{{ $membre->created_at->format('d/m/Y H:i') }}</dd>

                    <dt class="col-sm-5">Dernière modification</dt>
                    <dd class="col-sm-7">{{ $membre->updated_at->format('d/m/Y H:i') }}</dd>
                </dl>
            </div>
        </div>

        <!-- Actions rapides -->
        <div class="card mt-4">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-bolt me-2"></i> Actions
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('organisateur.membres.edit', $membre) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i> Modifier le membre
                    </a>
                    <form action="{{ route('organisateur.membres.destroy', $membre) }}"
                          method="POST"
                          onsubmit="return confirm('Supprimer ce membre ?')"
                          style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-trash me-1"></i> Supprimer le membre
                        </button>
                    </form>
                </div>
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
                        <div class="stat-number">{{ $membre->tontines()->count() }}</div>
                        <div class="stat-label">Tontines</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card success">
                    <div class="card-body">
                        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                        <div class="stat-number">{{ $membre->cotisations()->where('est_paye', 1)->count() }}</div>
                        <div class="stat-label">Cotisations payées</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card warning">
                    <div class="card-body">
                        <div class="stat-icon"><i class="fas fa-clock"></i></div>
                        <div class="stat-number">{{ $membre->cotisations()->where('est_paye', 0)->count() }}</div>
                        <div class="stat-label">En attente</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tontines du membre -->
        <div class="card">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <span><i class="fas fa-hand-holding-usd me-2"></i> Tontines</span>
                <span class="badge bg-light text-dark">{{ $membre->tontines()->count() }}</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nom</th>
                                <th>Montant</th>
                                <th>Date début</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($membre->tontines as $index => $tontine)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $tontine->nom }}</strong></td>
                                <td>{{ number_format($tontine->montant_base, 0, ',', ' ') }} FCFA</td>
                                <td>{{ \Carbon\Carbon::parse($tontine->date_debut)->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge bg-success">Active</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="fas fa-hand-holding-usd fa-2x d-block mb-2"></i>
                                    Aucune tontine
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Dernières cotisations -->
        <div class="card mt-4">
            <div class="card-header bg-warning text-white d-flex justify-content-between align-items-center">
                <span><i class="fas fa-money-bill-wave me-2"></i> Dernières cotisations</span>
                <span class="badge bg-light text-dark">{{ $membre->cotisations()->count() }}</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tontine</th>
                                <th>Tour</th>
                                <th>Montant</th>
                                <th>Statut</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($membre->cotisations()->latest()->take(10)->get() as $index => $cotisation)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $cotisation->tour->tontine->nom ?? 'N/A' }}</td>
                                <td>#{{ $cotisation->tour->numero_tour ?? 'N/A' }}</td>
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
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="fas fa-money-bill-wave fa-2x d-block mb-2"></i>
                                    Aucune cotisation
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($membre->cotisations()->count() > 10)
            <div class="card-footer text-center">
                <a href="{{ route('membre.cotisations.index') }}" class="btn btn-sm btn-primary">
                    Voir toutes les cotisations
                </a>
            </div>
            @endif
        </div>
    </div>
</div>

<div class="mt-4">
    <a href="{{ route('organisateur.membres.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i> Retour à la liste
    </a>
    <a href="{{ route('organisateur.membres.edit', $membre) }}" class="btn btn-primary">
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
    transition: transform 0.3s, box-shadow 0.3s;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.stat-card.primary { background: linear-gradient(135deg, #2c3e50, #3498db); }
.stat-card.success { background: linear-gradient(135deg, #27ae60, #2ecc71); }
.stat-card.warning { background: linear-gradient(135deg, #f39c12, #f1c40f); }

.stat-card .card-body {
    padding: 20px 24px;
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
    margin-bottom: 4px;
}

.stat-card .stat-label {
    font-size: 14px;
    opacity: 0.9;
    font-weight: 300;
}

.table {
    margin-bottom: 0;
}

.table thead th {
    background: #f8f9fa;
    border-bottom: 2px solid #e9ecef;
    font-weight: 600;
    color: #2c3e50;
    padding: 12px 16px;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.table tbody td {
    padding: 12px 16px;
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
</style>
@endsection
