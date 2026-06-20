@extends('admin.app')
{{-- Layout principal admin. --}}

@section('titre', 'Liste des tontines')
{{-- Titre pour le layout admin.app --}}

@section('contenu')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center pt-3 pb-2 mb-4 border-bottom">
    <div>
        <h1 class="h2 mb-1">Liste des tontines</h1>
        <p class="text-muted mb-0">
            Gérez toutes les tontines et suivez leur évolution en temps réel.
        </p>
    </div>
    <a href="{{ route('tontines.create') }}" class="btn btn-primary btn-sm mt-3 mt-md-0">
        <i class="fas fa-plus-circle me-1"></i> Créer une tontine
    </a>
</div>

{{-- Message flash de succès (création, édition, suppression) --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
    </div>
@endif

{{-- Filtres et recherche (optionnel mais utile) --}}
<div class="row g-3 mb-3">
    <div class="col-md-6 col-lg-4">
        <div class="input-group">
            <span class="input-group-text bg-light border-0">
                <i class="fas fa-search"></i>
            </span>
            <input type="text" class="form-control" placeholder="Rechercher une tontine..." id="searchTontine">
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <select class="form-select" id="filterStatus">
            <option value="">Tous les statuts</option>
            <option value="en-cours">En cours</option>
            <option value="terminee">Terminée</option>
        </select>
    </div>
    <div class="col-md-6 col-lg-2">
        <button class="btn btn-outline-secondary w-100" id="resetFilters">
            <i class="fas fa-undo me-1"></i> Réinitialiser
        </button>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        @if($tontines->count())
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tontinesTable">
                    <thead class="table-light">
                        <tr>
                            <th>
                                Nom
                            </th>
                            <th>
                                Date début
                            </th>
                            <th>
                                Date fin
                            </th>
                            <th>
                                Fréquence
                            </th>
                            <th>
                                Montant
                            </th>
                            <th>
                                Participants
                            </th>
                            <th>
                                Organisateur
                            </th>
                            <th>
                                Statut
                            </th>
                            <th class="text-end">
                                 Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tontines as $item)
                            @php
                                $dateDebut  = $item->date_debut ? \Carbon\Carbon::parse($item->date_debut) : null;
                                $dateFin    = $item->date_fin ? \Carbon\Carbon::parse($item->date_fin) : null;
                                $aujourdHui = \Carbon\Carbon::today();

                                // Calcul du statut
                                if ($dateFin && $dateFin->isPast()) {
                                    $statutClass = 'bg-danger';
                                    $statutLabel = 'Terminée';
                                    $statutIcon = 'fa-times-circle';
                                } elseif ($dateDebut && $dateDebut->isFuture()) {
                                    $statutClass = 'bg-warning text-dark';
                                    $statutLabel = 'À venir';
                                    $statutIcon = 'fa-clock';
                                } else {
                                    $statutClass = 'bg-success';
                                    $statutLabel = 'En cours';
                                    $statutIcon = 'fa-check-circle';
                                }

                                // Couleur de la fréquence
                                $frequenceColors = [
                                    'journalier' => 'bg-info text-dark',
                                    'hebdomadaire' => 'bg-primary',
                                    'bimensuel' => 'bg-success',
                                    'mensuel' => 'bg-warning text-dark',
                                    'trimestriel' => 'bg-secondary',
                                    'semestriel' => 'bg-dark',
                                    'annuel' => 'bg-danger',
                                ];
                                $frequenceClass = $frequenceColors[$item->frequence] ?? 'bg-light text-dark';
                            @endphp

                            <tr data-status="{{ $statutLabel }}">
                                {{-- Nom de la tontine avec lien --}}
                                <td class="fw-semibold">
                                    <a href="{{ route('tontines.show', $item) }}" class="text-decoration-none">
                                        <i class="fas fa-folder-open me-1 text-primary"></i>
                                        {{ $item->nom }}
                                    </a>
                                </td>

                                {{-- Date de début --}}
                                <td>
                                    <span class="badge bg-light text-dark">
                                        <i class="far fa-calendar-alt me-1"></i>
                                        {{ $dateDebut ? $dateDebut->format('d/m/Y') : '-' }}
                                    </span>
                                </td>

                                {{-- Date de fin --}}
                                <td>
                                    <span class="badge bg-light text-dark">
                                        <i class="far fa-calendar-alt me-1"></i>
                                        {{ $dateFin ? $dateFin->format('d/m/Y') : '-' }}
                                    </span>
                                </td>

                                {{-- Fréquence --}}
                                <td>
                                    @if($item->frequence)
                                        <span class="badge rounded-pill {{ $frequenceClass }}">
                                            <i class="fas fa-clock me-1"></i>
                                            {{ ucfirst($item->frequence) }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                {{-- Montant --}}
                                <td>
                                    <span class="fw-semibold text-success">
                                        {{ number_format($item->montant_base, 0, ',', ' ') }} F CFA
                                    </span>
                                </td>

                                {{-- Participants --}}
                                <td>
                                    <span class="badge bg-info text-dark rounded-pill">
                                        <i class="fas fa-user me-1"></i>
                                        {{ $item->nbre_personne }}
                                    </span>
                                </td>

                                {{-- Organisateur --}}
                                <td>
                                    @if($item->organisateur)
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-2">

                                            </div>
                                            {{ $item->organisateur->nom }} {{ $item->organisateur->prenom }}
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                {{-- Statut --}}
                                <td>
                                    <span class="badge {{ $statutClass }} rounded-pill px-3 py-2">
                                        <i class="fas {{ $statutIcon }} me-1"></i>
                                        {{ $statutLabel }}
                                    </span>
                                </td>

                                {{-- Actions --}}
                                <td class="text-end">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('tontines.show', $item) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Voir les détails">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('tontines.edit', $item) }}"
                                           class="btn btn-sm btn-outline-warning"
                                           title="Modifier">
                                            <i class="fas fa-pencil-alt"></i>
                                        </a>
                                        <form action="{{ route('tontines.destroy', $item) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette tontine ? Cette action est irréversible.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <div class="d-flex flex-column align-items-center">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">Aucune tontine pour le moment</h5>
                                        <p class="text-muted small">Commencez par créer votre première tontine</p>
                                        <a href="{{ route('tontines.create') }}" class="btn btn-primary btn-sm mt-2">
                                            <i class="fas fa-plus-circle me-1"></i> Créer une tontine
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <div class="d-flex flex-column align-items-center">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucune tontine pour le moment</h5>
                    <p class="text-muted small">Commencez par créer votre première tontine</p>
                    <a href="{{ route('tontines.create') }}" class="btn btn-primary btn-sm mt-2">
                        <i class="fas fa-plus-circle me-1"></i> Créer une tontine
                    </a>
                </div>
            </div>
        @endif
    </div>

    @if($tontines->hasPages())
        <div class="card-footer bg-white border-0">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center">
                <div class="text-muted small mb-2 mb-sm-0">
                    Affichage de {{ $tontines->firstItem() ?? 0 }} à {{ $tontines->lastItem() ?? 0 }} sur {{ $tontines->total() }} tontines
                </div>
                <div>
                    {{ $tontines->links() }}
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Filtre de recherche
        const searchInput = document.getElementById('searchTontine');
        const statusFilter = document.getElementById('filterStatus');
        const resetBtn = document.getElementById('resetFilters');
        const rows = document.querySelectorAll('#tontinesTable tbody tr');

        function filterTable() {
            const searchText = searchInput.value.toLowerCase();
            const statusValue = statusFilter.value;

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                const status = row.dataset.status || '';

                let show = true;

                if (searchText && !text.includes(searchText)) {
                    show = false;
                }

                if (statusValue && status !== statusValue) {
                    show = false;
                }

                row.style.display = show ? '' : 'none';
            });
        }

        searchInput.addEventListener('keyup', filterTable);
        statusFilter.addEventListener('change', filterTable);

        resetBtn.addEventListener('click', function() {
            searchInput.value = '';
            statusFilter.value = '';
            filterTable();
        });

        // Animation au survol des lignes
        document.querySelectorAll('#tontinesTable tbody tr').forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transition = 'background-color 0.2s';
            });
        });
    });
</script>
@endpush
@endsection
