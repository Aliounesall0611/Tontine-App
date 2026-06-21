@extends('layouts.app')

@section('title', 'Gestion des tours')
@section('page-title', 'Tours')
@section('page-subtitle', 'Gestion des tours de la tontine : ' . $tontine->nom)

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-calendar-alt me-2"></i> Liste des tours</span>
        <div>
            <a href="{{ route('organisateur.tours.create', $tontine) }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Nouveau tour
            </a>
            <span class="badge bg-primary ms-2">{{ $tours->total() ?? 0 }} tours</span>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>N°</th>
                        <th>Date</th>
                        <th>Montant</th>
                        <th>Bénéficiaire</th>
                        <th>Cotisations</th>
                        <th>Statut</th>
                        <th style="min-width: 180px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tours as $index => $tour)
                    @php
                        $total = $tour->cotisations->count();
                        $paye = $tour->cotisations->where('est_paye', 1)->count();
                    @endphp
                    <tr>
                        <td>{{ $tours->firstItem() + $index }}</td>
                        <td><strong>#{{ $tour->numero_tour }}</strong></td>
                        <td>{{ $tour->date ? \Carbon\Carbon::parse($tour->date)->format('d/m/Y') : '-' }}</td>
                        <td>{{ number_format($tour->montant ?? 0, 0, ',', ' ') }} FCFA</td>
                        <td>
                            @if($tour->beneficiaire)
                                <span class="badge bg-primary">{{ $tour->beneficiaire->prenom }} {{ $tour->beneficiaire->nom }}</span>
                            @else
                                <span class="text-muted">Non défini</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-success">{{ $paye }}</span>
                            <span class="badge bg-secondary">/</span>
                            <span class="badge bg-info">{{ $total }}</span>
                            <span class="badge bg-warning ms-1">{{ $total - $paye }} en attente</span>
                        </td>
                        <td>
                            @if($tour->statut == 'ouvert')
                                <span class="badge bg-success">Ouvert</span>
                            @else
                                <span class="badge bg-secondary">Fermé</span>
                            @endif
                        </td>
                        <td>
                            <!-- Boutons d'action organisés -->
                            <div class="d-flex flex-wrap gap-1" style="min-width: 180px;">
                                <!-- Voir -->
                                <a href="{{ route('organisateur.tours.show', [$tontine, $tour]) }}"
                                   class="btn btn-info btn-sm" title="Voir les détails">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <!-- Modifier -->
                                <a href="{{ route('organisateur.tours.edit', [$tontine, $tour]) }}"
                                   class="btn btn-primary btn-sm" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <!-- Cotisations -->
                                <a href="{{ route('organisateur.cotisations.index', $tontine) }}"
                                   class="btn btn-success btn-sm" title="Gérer les cotisations">
                                    <i class="fas fa-money-bill-wave"></i>
                                </a>

                                <!-- Terminer / Déjà terminé -->
                                @if($tour->statut == 'ouvert' && !$tour->termine)
                                    <form action="{{ route('organisateur.tours.terminer', [$tontine, $tour]) }}"
                                          method="POST"
                                          style="display:inline;"
                                          onsubmit="return confirm('Terminer ce tour et passer au bénéficiaire suivant ?')">
                                        @csrf
                                        <button type="submit" class="btn btn-warning btn-sm" title="Terminer le tour">
                                            <i class="fas fa-check-double"></i>
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-secondary btn-sm" title="Déjà terminé" disabled>
                                        <i class="fas fa-check"></i>
                                    </button>
                                @endif

                                <!-- Supprimer -->
                                <form action="{{ route('organisateur.tours.destroy', [$tontine, $tour]) }}"
                                      method="POST"
                                      onsubmit="return confirm('Supprimer ce tour ?')"
                                      style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">
                            <i class="fas fa-calendar-alt fa-3x d-block mb-3"></i>
                            <p class="fs-5">Aucun tour créé</p>
                            <a href="{{ route('organisateur.tours.create', $tontine) }}" class="btn btn-primary mt-2">
                                <i class="fas fa-plus me-1"></i> Créer un tour
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">
        {{ $tours->links() }}
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('organisateur.tontines.show', $tontine) }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i> Retour à la tontine
    </a>
</div>

<style>
/* Styles pour les boutons */
.btn-group-sm .btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
    border-radius: 0.2rem;
}

.d-flex {
    display: flex;
    flex-wrap: wrap;
}

.gap-1 {
    gap: 0.25rem;
}

/* Style pour les badges */
.badge {
    padding: 0.35rem 0.65rem;
    font-weight: 500;
}

/* Style pour les lignes du tableau */
.table tbody tr:hover {
    background-color: rgba(0, 0, 0, 0.02);
}

/* Couleurs des boutons personnalisées */
.btn-info {
    background-color: #17a2b8;
    border-color: #17a2b8;
    color: white;
}

.btn-info:hover {
    background-color: #138496;
    border-color: #117a8b;
}

.btn-warning {
    background-color: #ffc107;
    border-color: #ffc107;
    color: #212529;
}

.btn-warning:hover {
    background-color: #e0a800;
    border-color: #d39e00;
}
</style>
@endsection
