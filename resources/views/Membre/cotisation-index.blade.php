@extends('Membre.app')

@section('titre', 'Mes cotisations')

@section('contenu')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center pt-3 pb-2 mb-4 border-bottom">
    <div>
        <h1 class="h2 mb-1">
            <i class="fas fa-file-invoice-dollar text-primary me-2"></i>
            Historique de mes cotisations
        </h1>
        <p class="text-muted mb-0">
            <i class="fas fa-user-circle me-1"></i>
            {{ $membre->nom }} {{ $membre->prenom }}
            @if($tontine)
                <span class="mx-1">•</span>
                <i class="fas fa-handshake me-1"></i>
                Tontine : <strong>{{ $tontine->nom }}</strong>
            @endif
        </p>
    </div>
    <div class="mt-2 mt-md-0">
        <a href="{{ route('membre.dashboard') }}" class="btn btn-outline-secondary me-2">
            <i class="fas fa-arrow-left me-1"></i> Retour
        </a>
    </div>
</div>

{{-- Cartes de résumé --}}
@if($cotisations->count() > 0)
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-muted text-uppercase d-block">Total</small>
                        <h4 class="mb-0 fw-bold text-primary">{{ number_format($cotisations->sum('montant'), 0, ',', ' ') }}</h4>
                        <small class="text-muted">FCFA</small>
                    </div>
                    <div class="bg-primary bg-opacity-10 rounded-circle p-2">
                        <i class="fas fa-hand-holding-usd text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-muted text-uppercase d-block">Nombre</small>
                        <h4 class="mb-0 fw-bold text-success">{{ $cotisations->count() }}</h4>
                        <small class="text-muted">cotisations</small>
                    </div>
                    <div class="bg-success bg-opacity-10 rounded-circle p-2">
                        <i class="fas fa-coins text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-muted text-uppercase d-block">Moyenne</small>
                        <h4 class="mb-0 fw-bold text-info">{{ number_format($cotisations->avg('montant'), 0, ',', ' ') }}</h4>
                        <small class="text-muted">FCFA</small>
                    </div>
                    <div class="bg-info bg-opacity-10 rounded-circle p-2">
                        <i class="fas fa-calculator text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-muted text-uppercase d-block">Dernière</small>
                        <h6 class="mb-0 fw-bold text-warning">
                            {{ \Carbon\Carbon::parse($cotisations->first()->date_paiement)->format('d/m/Y') }}
                        </h6>
                        <small class="text-muted">{{ number_format($cotisations->first()->montant, 0, ',', ' ') }} FCFA</small>
                    </div>
                    <div class="bg-warning bg-opacity-10 rounded-circle p-2">
                        <i class="fas fa-clock text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

{{-- Filtres et recherche --}}
<div class="row g-3 mb-4">
    <div class="col-md-8">
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0">
                <i class="fas fa-search text-muted"></i>
            </span>
            <input type="text" id="searchCotisation" class="form-control border-start-0" placeholder="Rechercher une cotisation...">
        </div>
    </div>
    <div class="col-md-4">
        <select id="filterTontine" class="form-select">
            <option value="">Toutes les tontines</option>
            @foreach($tontines ?? [] as $t)
                <option value="{{ $t->id }}">{{ $t->nom }}</option>
            @endforeach
        </select>
    </div>
</div>

{{-- Tableau des cotisations amélioré --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-list-ul text-primary me-2"></i>
            Liste des cotisations
        </h5>
        <span class="badge bg-primary rounded-pill">{{ $cotisations->count() }} cotisation(s)</span>
    </div>
    <div class="card-body p-0">
        @if($cotisations->count())
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="cotisationsTable">
                    <thead class="table-light">
                        <tr>
                            <th><i class="fas fa-hashtag me-1"></i>#</th>
                            <th><i class="fas fa-calendar-day me-1"></i>Date paiement</th>
                            <th><i class="fas fa-coins me-1"></i>Montant</th>
                            <th><i class="fas fa-sync-alt me-1"></i>Tour</th>
                            <th><i class="fas fa-handshake me-1"></i>Tontine</th>
                            <th><i class="fas fa-check-circle me-1"></i>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cotisations as $index => $cotisation)
                            <tr>
                                <td>
                                    <span class="badge bg-secondary">{{ $loop->iteration }}</span>
                                </td>
                                <td>
                                    <strong>{{ \Carbon\Carbon::parse($cotisation->date_paiement)->format('d/m/Y') }}</strong>
                                    <br>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($cotisation->date_paiement)->format('H:i') }}</small>
                                </td>
                                <td>
                                    <span class="fw-bold text-success">
                                        <i class="fas fa-arrow-up me-1"></i>
                                        {{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA
                                    </span>
                                </td>
                                <td>
                                    @if($cotisation->tour)
                                        <span class="badge bg-info">
                                            <i class="fas fa-sync-alt me-1"></i>
                                            Tour #{{ $cotisation->tour->numero_tour }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">—</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-primary bg-opacity-10 text-primary">
                                        <i class="fas fa-handshake me-1"></i>
                                        {{ $cotisation->tontine->nom ?? '—' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-success">
                                        <i class="fas fa-check-circle me-1"></i> Validé
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if(method_exists($cotisations, 'links'))
                <div class="card-footer bg-white border-0 py-3">
                    {{ $cotisations->links() }}
                </div>
            @endif
        @else
            <div class="text-center text-muted py-5">
                <i class="fas fa-receipt fa-4x mb-3 d-block text-primary opacity-50"></i>
                <h5 class="mb-2">Aucune cotisation enregistrée</h5>
                <p class="mb-0">Vous n'avez pas encore effectué de cotisation.</p>
                <small class="text-muted">Les cotisations apparaîtront ici dès que vous en effectuerez une.</small>
            </div>
        @endif
    </div>
</div>

{{-- Section statistiques supplémentaires --}}
@if($cotisations->count() > 0)
<div class="row g-3 mt-3">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted mb-3">
                    <i class="fas fa-chart-bar text-primary me-2"></i>
                    Répartition des paiements
                </h6>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span>Montant total</span>
                    <span class="fw-bold">{{ number_format($cotisations->sum('montant'), 0, ',', ' ') }} FCFA</span>
                </div>
                <div class="progress" style="height: 8px;">
                    <div class="progress-bar bg-primary" style="width: 100%"></div>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-3 mb-2">
                    <span>Nombre de paiements</span>
                    <span class="fw-bold">{{ $cotisations->count() }}</span>
                </div>
                <div class="progress" style="height: 8px;">
                    <div class="progress-bar bg-success" style="width: 100%"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted mb-3">
                    <i class="fas fa-clock text-info me-2"></i>
                    Dernières activités
                </h6>
                <ul class="list-unstyled mb-0">
                    @foreach($cotisations->take(3) as $cotisation)
                        <li class="d-flex align-items-center mb-2 pb-2 border-bottom">
                            <div class="bg-success bg-opacity-10 rounded-circle p-2 me-2">
                                <i class="fas fa-check-circle text-success"></i>
                            </div>
                            <div>
                                <small class="d-block text-muted">
                                    {{ \Carbon\Carbon::parse($cotisation->date_paiement)->diffForHumans() }}
                                </small>
                                <span class="fw-bold">{{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA</span>
                                <span class="text-muted">• {{ $cotisation->tontine->nom ?? '' }}</span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endif

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Recherche dans le tableau
    const searchInput = document.getElementById('searchCotisation');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('#cotisationsTable tbody tr');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    }

    // Filtre par tontine
    const filterSelect = document.getElementById('filterTontine');
    if (filterSelect) {
        filterSelect.addEventListener('change', function() {
            const filterValue = this.value;
            const rows = document.querySelectorAll('#cotisationsTable tbody tr');

            rows.forEach(row => {
                const tontineCell = row.querySelector('td:nth-child(5)');
                if (tontineCell) {
                    const tontineText = tontineCell.textContent.trim();
                    if (!filterValue || tontineText.includes(filterValue)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                }
            });
        });
    }
});
</script>
@endsection
