@extends('admin.app')
{{-- Layout principal admin. --}}

@section('contenu')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center pt-3 pb-2 mb-4 border-bottom">
    <div>
        <h1 class="h2 mb-1">
            <i class="fas fa-chart-pie text-primary me-2"></i>
            Tableau de bord
        </h1>
        <p class="text-muted mb-0">
            <i class="fas fa-calendar-alt me-1"></i>
            {{ \Carbon\Carbon::now()->format('l d F Y') }}
        </p>
    </div>
    <div class="mt-2 mt-md-0">
        <button onclick="window.location.reload();" class="btn btn-outline-primary me-2">
            <i class="fas fa-sync-alt me-1"></i> Rafraîchir
        </button>
    </div>
</div>

{{-- Statistiques globales améliorées --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-uppercase small text-muted mb-2">Membres</h6>
                        <h3 class="mb-0 fw-bold text-primary">{{ $totalMembres }}</h3>
                        <small class="text-muted">inscrits</small>
                    </div>
                    <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-users fa-2x text-primary"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-uppercase small text-muted mb-2">Tontines</h6>
                        <h3 class="mb-0 fw-bold text-success">{{ $totalTontines }}</h3>
                        <small class="text-muted">actives</small>
                    </div>
                    <div class="bg-success bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-handshake fa-2x text-success"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-success" style="width: 100%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-uppercase small text-muted mb-2">Organisateurs</h6>
                        <h3 class="mb-0 fw-bold text-info">{{ $totalOrganisateurs }}</h3>
                        <small class="text-muted">enregistrés</small>
                    </div>
                    <div class="bg-info bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-user-tie fa-2x text-info"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-info" style="width: 100%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-uppercase small text-muted mb-2">Total cotisations</h6>
                        <h3 class="mb-0 fw-bold text-warning">{{ number_format($totalCotisations, 0, ',', ' ') }}</h3>
                        <small class="text-muted">FCFA</small>
                    </div>
                    <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-money-bill-wave fa-2x text-warning"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-warning" style="width: 100%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Statistiques de cotisations récentes --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-uppercase small text-muted mb-2">
                            <i class="fas fa-calendar-day text-primary me-1"></i>
                            Cotisations aujourd'hui
                        </h6>
                        <h3 class="mb-0 fw-bold text-primary">{{ $cotisationsAujourdHui }}</h3>
                        <small class="text-muted">paiements effectués</small>
                    </div>
                    <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-calendar-check fa-2x text-primary"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-primary" style="width: {{ $cotisationsAujourdHui > 0 ? '100' : '0' }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-uppercase small text-muted mb-2">
                            <i class="fas fa-calendar-week text-success me-1"></i>
                            Cotisations cette semaine
                        </h6>
                        <h3 class="mb-0 fw-bold text-success">{{ $cotisationsSemaine }}</h3>
                        <small class="text-muted">paiements effectués</small>
                    </div>
                    <div class="bg-success bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-calendar-alt fa-2x text-success"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-success" style="width: {{ $cotisationsSemaine > 0 ? '100' : '0' }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tableaux des dernières activités --}}
<div class="row g-4">
    {{-- Dernières cotisations --}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-history text-primary me-2"></i>
                    Dernières cotisations
                </h5>
                <span class="badge bg-primary rounded-pill">{{ $derniereCotisations->count() }}</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th><i class="fas fa-user me-1"></i>Membre</th>
                                <th><i class="fas fa-handshake me-1"></i>Tontine</th>
                                <th><i class="fas fa-coins me-1"></i>Montant</th>
                                <th><i class="fas fa-calendar-day me-1"></i>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($derniereCotisations as $cotisation)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-secondary bg-opacity-10 rounded-circle p-1 me-2" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-user text-secondary small"></i>
                                            </div>
                                            <div>
                                                <strong>{{ $cotisation->membre->nom ?? '-' }}</strong>
                                                <small class="d-block text-muted">{{ $cotisation->membre->prenom ?? '' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary bg-opacity-10 text-primary">
                                            {{ $cotisation->tontine->nom ?? '-' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-success">
                                            {{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA
                                        </span>
                                    </td>
                                    <td>
                                        <small>
                                            {{ \Carbon\Carbon::parse($cotisation->date_paiement)->format('d/m/Y') }}
                                            <br>
                                            <span class="text-muted">{{ \Carbon\Carbon::parse($cotisation->date_paiement)->format('H:i') }}</span>
                                        </small>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4">
                                        <i class="fas fa-inbox fa-2x d-block mb-2 text-muted"></i>
                                        <span class="text-muted">Aucune cotisation enregistrée.</span>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Prochains tours --}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-calendar-next text-success me-2"></i>
                    Prochains tours
                </h5>
                <span class="badge bg-success rounded-pill">{{ $toursAVenir->count() }}</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th><i class="fas fa-handshake me-1"></i>Tontine</th>
                                <th><i class="fas fa-sync-alt me-1"></i>Tour</th>
                                <th><i class="fas fa-calendar-day me-1"></i>Date</th>
                                <th><i class="fas fa-user me-1"></i>Bénéficiaire</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($toursAVenir as $tour)
                                <tr>
                                    <td>
                                        <span class="badge bg-info bg-opacity-10 text-info">
                                            {{ $tour->tontine->nom ?? '-' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-warning text-dark">
                                            #{{ $tour->numero_tour }}
                                        </span>
                                    </td>
                                    <td>
                                        <strong>{{ \Carbon\Carbon::parse($tour->date_tour)->format('d/m/Y') }}</strong>
                                    </td>
                                    <td>
                                        @if($tour->beneficiaire)
                                            <div class="d-flex align-items-center">
                                                <div class="bg-success bg-opacity-10 rounded-circle p-1 me-2" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">
                                                    <i class="fas fa-user-check text-success small"></i>
                                                </div>
                                                <div>
                                                    <strong>{{ $tour->beneficiaire->nom }}</strong>
                                                    <small class="d-block text-muted">{{ $tour->beneficiaire->prenom }}</small>
                                                </div>
                                            </div>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-clock me-1"></i> Non défini
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4">
                                        <i class="fas fa-calendar-times fa-2x d-block mb-2 text-muted"></i>
                                        <span class="text-muted">Aucun tour à venir.</span>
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

{{-- Tontines récentes --}}
<div class="row mt-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-plus-circle text-primary me-2"></i>
                    Tontines récentes
                </h5>
                <span class="badge bg-primary rounded-pill">{{ $tontinesRecentes->count() }}</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th><i class="fas fa-tag me-1"></i>Nom</th>
                                <th><i class="fas fa-calendar-day me-1"></i>Date début</th>
                                <th><i class="fas fa-coins me-1"></i>Montant base</th>
                                <th><i class="fas fa-users me-1"></i>Membres</th>
                                <th><i class="fas fa-user-tie me-1"></i>Organisateur</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tontinesRecentes as $tontine)
                                <tr>
                                    <td>
                                        <strong class="text-primary">{{ $tontine->nom }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-info bg-opacity-10 text-info">
                                            <i class="fas fa-calendar-alt me-1"></i>
                                            {{ \Carbon\Carbon::parse($tontine->date_debut)->format('d/m/Y') }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="fw-bold">{{ number_format($tontine->montant_base, 0, ',', ' ') }} FCFA</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary rounded-pill">
                                            <i class="fas fa-users me-1"></i>
                                            {{ $tontine->membres->count() ?? 0 }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-secondary bg-opacity-10 rounded-circle p-1 me-2" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-user-tie text-secondary small"></i>
                                            </div>
                                            <div>
                                                <strong>{{ $tontine->organisateur?->nom ?? '-' }}</strong>
                                                <small class="d-block text-muted">{{ $tontine->organisateur?->prenom ?? '' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <i class="fas fa-inbox fa-2x d-block mb-2 text-muted"></i>
                                        <span class="text-muted">Aucune tontine trouvée.</span>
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

{{-- Section d'activité rapide --}}
<div class="row mt-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm bg-primary bg-opacity-10">
            <div class="card-body">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div>
                        <h5 class="mb-1">
                            <i class="fas fa-rocket text-primary me-2"></i>
                            Actions rapides
                        </h5>
                        <p class="text-muted mb-0 small">Gérez rapidement votre plateforme</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('membres.index') }}" class="btn btn-primary">
                            <i class="fas fa-users me-1"></i> Membres
                        </a>
                        <a href="{{ route('tontines.index') }}" class="btn btn-success">
                            <i class="fas fa-handshake me-1"></i> Tontines
                        </a>
                        <a href="{{ route('cotisations.index') }}" class="btn btn-info text-white">
                            <i class="fas fa-coins me-1"></i> Cotisations
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
