@extends('layouts.app')

@section('title', 'Détails du tour')
@section('page-title', 'Détails du tour')
@section('page-subtitle', 'Tour n°' . $tour->numero_tour . ' - ' . $tontine->nom)

@section('content')
<div class="row g-4">
    <!-- Colonne gauche : Informations -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-info text-white">
                <i class="fas fa-info-circle me-2"></i> Informations
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-5">Numéro</dt>
                    <dd class="col-sm-7"><strong>#{{ $tour->numero_tour }}</strong></dd>

                    <dt class="col-sm-5">Date</dt>
                    <dd class="col-sm-7">{{ $tour->date ? \Carbon\Carbon::parse($tour->date)->format('d/m/Y') : '-' }}</dd>

                    <dt class="col-sm-5">Montant</dt>
                    <dd class="col-sm-7"><strong>{{ number_format($tour->montant ?? 0, 0, ',', ' ') }} FCFA</strong></dd>

                    <dt class="col-sm-5">Statut</dt>
                    <dd class="col-sm-7">
                        @if($tour->statut == 'ouvert')
                            <span class="badge bg-success">Ouvert</span>
                        @else
                            <span class="badge bg-secondary">Fermé</span>
                        @endif
                    </dd>

                    <dt class="col-sm-5">Description</dt>
                    <dd class="col-sm-7">{{ $tour->description ?? '-' }}</dd>

                    <dt class="col-sm-5">Terminé</dt>
                    <dd class="col-sm-7">
                        @if($tour->termine)
                            <span class="badge bg-success">Oui</span>
                        @else
                            <span class="badge bg-secondary">Non</span>
                        @endif
                    </dd>

                    <dt class="col-sm-5">Bénéficiaire</dt>
                    <dd class="col-sm-7">
                        @if($tour->beneficiaire)
                            <span class="badge bg-primary">{{ $tour->beneficiaire->prenom }} {{ $tour->beneficiaire->nom }}</span>
                        @else
                            <span class="text-muted">Non défini</span>
                        @endif
                    </dd>

                    <dt class="col-sm-5">Créé le</dt>
                    <dd class="col-sm-7">{{ $tour->created_at->format('d/m/Y H:i') }}</dd>

                    <dt class="col-sm-5">Dernière modification</dt>
                    <dd class="col-sm-7">{{ $tour->updated_at->format('d/m/Y H:i') }}</dd>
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
                    <a href="{{ route('organisateur.tours.edit', [$tontine, $tour]) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i> Modifier le tour
                    </a>
                    <a href="{{ route('organisateur.cotisations.index', $tontine) }}" class="btn btn-success">
                        <i class="fas fa-money-bill-wave me-1"></i> Gérer les cotisations
                    </a>

                    <!-- ============================================ -->
                    <!-- BOUTON TERMINER LE TOUR                       -->
                    <!-- ============================================ -->
                    @if($tour->statut == 'ouvert' && !$tour->termine)
                        <form action="{{ route('organisateur.tours.terminer', [$tontine, $tour]) }}"
                              method="POST"
                              onsubmit="return confirm('Terminer ce tour et passer au bénéficiaire suivant ?')">
                            @csrf
                            <button type="submit" class="btn btn-info w-100">
                                <i class="fas fa-check-double me-1"></i> Terminer le tour
                            </button>
                        </form>
                    @else
                        <button class="btn btn-secondary w-100" disabled>
                            <i class="fas fa-check-double me-1"></i> Tour terminé
                        </button>
                    @endif

                    <form action="{{ route('organisateur.tours.destroy', [$tontine, $tour]) }}"
                          method="POST"
                          onsubmit="return confirm('Supprimer ce tour ?')"
                          style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-trash me-1"></i> Supprimer le tour
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Colonne droite : Cotisations -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <span><i class="fas fa-money-bill-wave me-2"></i> Cotisations</span>
                <div>
                    <span class="badge bg-light text-dark me-2">{{ $tour->cotisations->count() }}</span>
                    @if($tour->cotisations->where('est_paye', 0)->count() > 0)
                        <form action="{{ route('organisateur.cotisations.payerTour', [$tontine, $tour]) }}"
                              method="POST"
                              style="display:inline;"
                              onsubmit="return confirm('Valider toutes les cotisations en attente ?')">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-light">
                                <i class="fas fa-check-double"></i> Tout valider
                            </button>
                        </form>
                    @endif
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Membre</th>
                                <th>Montant</th>
                                <th>Statut</th>
                                <th>Date paiement</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tour->cotisations as $index => $cotisation)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $cotisation->membre->prenom }} {{ $cotisation->membre->nom }}</strong></td>
                                <td>{{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA</td>
                                <td>
                                    @if($cotisation->est_paye)
                                        <span class="badge bg-success">Payé</span>
                                    @else
                                        <span class="badge bg-warning">En attente</span>
                                    @endif
                                </td>
                                <td>{{ $cotisation->date_paiement ? \Carbon\Carbon::parse($cotisation->date_paiement)->format('d/m/Y') : '-' }}</td>
                                <td>
                                    @if(!$cotisation->est_paye)
                                        <form action="{{ route('organisateur.cotisations.valider', [$tontine, $cotisation]) }}"
                                              method="POST"
                                              style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" title="Valider">
                                                <i class="fas fa-check"></i> Valider
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('organisateur.cotisations.annuler', [$tontine, $cotisation]) }}"
                                              method="POST"
                                              style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-warning" title="Annuler">
                                                <i class="fas fa-undo"></i> Annuler
                                            </button>
                                        </form>
                                    @endif
                                </td>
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
        </div>

        <!-- Statistiques des cotisations -->
        @php
            $total = $tour->cotisations->count();
            $paye = $tour->cotisations->where('est_paye', 1)->count();
            $enAttente = $tour->cotisations->where('est_paye', 0)->count();
            $tauxPaiement = $total > 0 ? round(($paye / $total) * 100, 2) : 0;
        @endphp
        <div class="card mt-4">
            <div class="card-header bg-info text-white">
                <i class="fas fa-chart-bar me-2"></i> Résumé des cotisations
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <div class="fs-2 fw-bold text-primary">{{ $total }}</div>
                            <div class="text-muted small">Total cotisations</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <div class="fs-2 fw-bold text-success">{{ $paye }}</div>
                            <div class="text-muted small">Payées</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <div class="fs-2 fw-bold text-warning">{{ $enAttente }}</div>
                            <div class="text-muted small">En attente</div>
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Taux de paiement</span>
                        <span><strong>{{ $tauxPaiement }}%</strong></span>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-success" role="progressbar"
                             style="width: {{ $tauxPaiement }}%"
                             aria-valuenow="{{ $tauxPaiement }}" aria-valuemin="0" aria-valuemax="100">
                        </div>
                        <div class="progress-bar bg-warning" role="progressbar"
                             style="width: {{ 100 - $tauxPaiement }}%"
                             aria-valuenow="{{ 100 - $tauxPaiement }}" aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Prochain bénéficiaire -->
        @if($tour->statut == 'ouvert' && !$tour->termine && $tour->beneficiaire)
        <div class="card mt-4">
            <div class="card-header bg-warning text-white">
                <i class="fas fa-arrow-right me-2"></i> Prochain bénéficiaire
            </div>
            <div class="card-body text-center">
                @php
                    $membres = $tontine->membres;
                    $membresIds = $membres->pluck('id')->toArray();
                    $currentIndex = array_search($tour->beneficiaire_id, $membresIds);
                    $nextIndex = ($currentIndex + 1) % count($membresIds);
                    $prochainBeneficiaire = \App\Models\Membre::find($membresIds[$nextIndex]);
                @endphp
                @if($prochainBeneficiaire)
                    <div class="py-3">
                        <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex p-3">
                            <i class="fas fa-user fa-2x text-primary"></i>
                        </div>
                        <h5 class="mt-2">{{ $prochainBeneficiaire->prenom }} {{ $prochainBeneficiaire->nom }}</h5>
                        <p class="text-muted small">Sera le bénéficiaire du prochain tour</p>
                        <span class="badge bg-info">Prochain tour</span>
                    </div>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>

<div class="mt-4">
    <a href="{{ route('organisateur.tours.index', $tontine) }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i> Retour à la liste
    </a>
    <a href="{{ route('organisateur.tours.edit', [$tontine, $tour]) }}" class="btn btn-primary">
        <i class="fas fa-edit me-1"></i> Modifier
    </a>
    <a href="{{ route('organisateur.cotisations.index', $tontine) }}" class="btn btn-success">
        <i class="fas fa-money-bill-wave me-1"></i> Voir toutes les cotisations
    </a>
</div>

<style>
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

.card-body {
    padding: 20px 24px;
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

.badge {
    padding: 5px 12px;
    font-weight: 500;
    border-radius: 20px;
}

.progress {
    border-radius: 10px;
    overflow: hidden;
}

.btn {
    border-radius: 8px;
    padding: 8px 20px;
    font-weight: 500;
}

.btn-sm {
    padding: 4px 12px;
    font-size: 13px;
}

.d-grid {
    display: grid;
    gap: 8px;
}

.rounded-circle {
    border-radius: 50%;
}
</style>
@endsection
