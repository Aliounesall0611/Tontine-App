@extends('Membre.app')

@section('titre', 'Mon espace membre')

@section('contenu')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center pt-3 pb-2 mb-4 border-bottom">
    <div>
        <h1 class="h2 mb-1">
            <i class="fas fa-chart-pie text-primary me-2"></i>
            Mon tableau de bord
        </h1>
        <p class="text-muted mb-0">
            <i class="fas fa-user-check me-1 text-success"></i>
            Bonjour, {{ $membre->nom }} {{ $membre->prenom }}
        </p>
    </div>
    <div class="mt-2 mt-md-0">
        <a href="{{ route('membre.profile.edit') }}" class="btn btn-outline-primary">
            <i class="fas fa-user-edit me-1"></i> Modifier mon profil
        </a>
    </div>
</div>

{{-- Cartes statistiques améliorées --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-uppercase small text-muted mb-2">Total cotisé</h6>
                        <h3 class="mb-0 fw-bold text-primary">{{ number_format($totalCotisations, 0, ',', ' ') }}</h3>
                        <small class="text-muted">FCFA</small>
                    </div>
                    <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-hand-holding-usd fa-2x text-primary"></i>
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
                        <h6 class="text-uppercase small text-muted mb-2">Cotisations</h6>
                        <h3 class="mb-0 fw-bold text-success">{{ $nbCotisations }}</h3>
                        <small class="text-muted">paiements effectués</small>
                    </div>
                    <div class="bg-success bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-coins fa-2x text-success"></i>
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
                        <h6 class="text-uppercase small text-muted mb-2">Moyenne</h6>
                        <h3 class="mb-0 fw-bold text-info">{{ number_format($moyenneCotisations, 0, ',', ' ') }}</h3>
                        <small class="text-muted">FCFA par cotisation</small>
                    </div>
                    <div class="bg-info bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-calculator fa-2x text-info"></i>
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
                        <h6 class="text-uppercase small text-muted mb-2">Prochain tour</h6>
                        @if($prochainTour)
                            <h5 class="mb-0 fw-bold text-warning">#{{ $prochainTour->numero_tour }}</h5>
                            <small class="text-muted">{{ \Carbon\Carbon::parse($prochainTour->date_tour)->format('d/m/Y') }}</small>
                        @else
                            <h6 class="mb-0 text-muted">Aucun tour</h6>
                        @endif
                    </div>
                    <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-calendar-check fa-2x text-warning"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-warning" style="width: 75%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Cartes d'informations --}}
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0">
                    <i class="fas fa-user-circle text-primary me-2"></i>
                    Mes informations
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="bg-primary bg-opacity-10 p-2 rounded me-2">
                                <i class="fas fa-envelope text-primary"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Email</small>
                                <strong>{{ $membre->email }}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="bg-success bg-opacity-10 p-2 rounded me-2">
                                <i class="fas fa-phone text-success"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Téléphone</small>
                                <strong>{{ $membre->telephone }}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="bg-info bg-opacity-10 p-2 rounded me-2">
                                <i class="fas fa-id-card text-info"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">CNI</small>
                                <strong>{{ $membre->cni }}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="bg-warning bg-opacity-10 p-2 rounded me-2">
                                <i class="fas fa-map-marker-alt text-warning"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Adresse</small>
                                <strong>{{ $membre->adresse ?? 'Non renseignée' }}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-start">
                            <div class="bg-danger bg-opacity-10 p-2 rounded me-2">
                                <i class="fas fa-calendar-alt text-danger"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Date de naissance</small>
                                <strong>{{ $membre->date_naissance ? \Carbon\Carbon::parse($membre->date_naissance)->format('d/m/Y') : 'Non renseignée' }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-handshake text-primary me-2"></i>
                    Ma tontine
                </h5>
                @if($tontine)
                    <a href="{{ route('membre.tontine.show', $tontine->id) }}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-eye me-1"></i> Voir
                    </a>
                @endif
            </div>
            <div class="card-body">
                @if($tontine)
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="bg-primary bg-opacity-10 p-3 rounded">
                                <small class="text-muted d-block">Nom</small>
                                <h6 class="mb-0">{{ $tontine->nom }}</h6>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="bg-success bg-opacity-10 p-3 rounded">
                                <small class="text-muted d-block">Montant de base</small>
                                <h6 class="mb-0">{{ number_format($tontine->montant_base, 0, ',', ' ') }} FCFA</h6>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="bg-info bg-opacity-10 p-3 rounded">
                                <small class="text-muted d-block">Date de début</small>
                                <h6 class="mb-0">{{ \Carbon\Carbon::parse($tontine->date_debut)->format('d/m/Y') }}</h6>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="bg-warning bg-opacity-10 p-3 rounded">
                                <small class="text-muted d-block">Membres</small>
                                <h6 class="mb-0">{{ $tontine->membres->count() }} participants</h6>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-users-slash fa-3x mb-3 d-block"></i>
                        <p class="mb-0">Vous n'êtes lié à aucune tontine pour le moment.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Tableau des cotisations récentes amélioré --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-history text-primary me-2"></i>
            Mes cotisations récentes
        </h5>
        @if($cotisations->count() > 0)
            <a href="{{ route('membre.cotisations.index') }}" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-list me-1"></i> Voir tout
            </a>
        @endif
    </div>
    <div class="card-body p-0">
        @if($cotisations->count())
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th><i class="fas fa-calendar-day me-1"></i>Date paiement</th>
                            <th><i class="fas fa-coins me-1"></i>Montant</th>
                            <th><i class="fas fa-sync-alt me-1"></i>Tour</th>
                            <th><i class="fas fa-handshake me-1"></i>Tontine</th>
                            <th class="text-center"><i class="fas fa-check-circle me-1"></i>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cotisations as $cotisation)
                            <tr>
                                <td>
                                    <strong>{{ \Carbon\Carbon::parse($cotisation->date_paiement)->format('d/m/Y') }}</strong>
                                    <br>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($cotisation->date_paiement)->format('H:i') }}</small>
                                </td>
                                <td>
                                    <span class="fw-bold">{{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA</span>
                                </td>
                                <td>
                                    @if($cotisation->tour)
                                        <span class="badge bg-info">Tour #{{ $cotisation->tour->numero_tour }}</span>
                                    @else
                                        <span class="badge bg-secondary">—</span>
                                    @endif
                                </td>
                                <td>{{ $cotisation->tontine->nom ?? '—' }}</td>
                                <td class="text-center">
                                    <span class="badge bg-success">
                                        <i class="fas fa-check-circle me-1"></i> Validé
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center text-muted py-5">
                <i class="fas fa-receipt fa-3x mb-3 d-block"></i>
                <p class="mb-2">Aucune cotisation enregistrée pour le moment.</p>
                <small>Commencez à cotiser dès maintenant !</small>
            </div>
        @endif
    </div>
</div>
@endsection
