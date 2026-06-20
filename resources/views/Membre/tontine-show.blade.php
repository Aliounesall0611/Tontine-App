@extends('Membre.app')

@section('titre', 'Ma tontine')

@section('contenu')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center pt-3 pb-2 mb-4 border-bottom">
    <div>
        <h1 class="h2 mb-1">
            <i class="fas fa-hand-holding-usd text-primary me-2"></i>
            Tontine : {{ $tontine->nom }}
        </h1>
        <p class="text-muted mb-0">
            <i class="fas fa-info-circle me-1"></i>
            Détails de la tontine, membres et tours.
        </p>
    </div>
    <div class="mt-2 mt-md-0">
        <a href="{{ route('membre.dashboard') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Retour
        </a>
    </div>
</div>



<div class="row g-4 mb-4">
    {{-- Informations générales --}}
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle text-primary me-2"></i>
                    Informations générales
                </h5>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-start mb-3">
                    <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                        <i class="fas fa-user-tie text-primary"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Organisateur</small>
                        <strong>{{ $tontine->organisateur?->nom ?? '—' }}</strong>
                    </div>
                </div>
                <div class="d-flex align-items-start mb-3">
                    <div class="bg-success bg-opacity-10 p-2 rounded me-3">
                        <i class="fas fa-coins text-success"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Montant de base</small>
                        <strong>{{ number_format($tontine->montant_base, 0, ',', ' ') }} FCFA</strong>
                    </div>
                </div>
                <div class="d-flex align-items-start">
                    <div class="bg-info bg-opacity-10 p-2 rounded me-3">
                        <i class="fas fa-calendar-check text-info"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Date de début</small>
                        <strong>{{ \Carbon\Carbon::parse($tontine->date_debut)->format('d/m/Y') }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Prochain bénéficiaire --}}
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0">
                    <i class="fas fa-trophy text-warning me-2"></i>
                    Prochain bénéficiaire
                </h5>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                @if($prochainBeneficiaire)
                    <div class="text-center">
                        <div class="bg-warning bg-opacity-10 rounded-circle p-4 mb-3 mx-auto" style="width: 80px; height: 80px;">
                            <i class="fas fa-user-circle fa-3x text-warning"></i>
                        </div>
                        <h5 class="mb-1">{{ $prochainBeneficiaire->nom }} {{ $prochainBeneficiaire->prenom }}</h5>
                        <p class="text-muted mb-0">
                            <i class="fas fa-phone me-1"></i>
                            {{ $prochainBeneficiaire->telephone }}
                        </p>
                        <span class="badge bg-warning text-dark mt-2">
                            <i class="fas fa-clock me-1"></i> Prochain tour
                        </span>
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-user-slash fa-3x mb-3 d-block"></i>
                        <p class="mb-0">Aucun bénéficiaire déterminé.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Liste des membres --}}
    <div class="col-lg-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-users text-primary me-2"></i>
                    Membres
                </h5>
                <span class="badge bg-primary rounded-pill">{{ $tontine->membres->count() }}</span>
            </div>
            <div class="card-body">
                @if($tontine->membres->count())
                    <div class="list-group list-group-flush">
                        @foreach($tontine->membres as $m)
                            <div class="list-group-item px-0 py-3 border-0 border-bottom">
                                <div class="d-flex align-items-center">
                                    <div class="bg-secondary bg-opacity-10 rounded-circle p-2 me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-user text-secondary"></i>
                                    </div>
                                    <div>
                                        <strong>{{ $m->nom }} {{ $m->prenom }}</strong>
                                        <div class="text-muted small">
                                            <i class="fas fa-phone me-1"></i>
                                            {{ $m->telephone }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-users-slash fa-3x mb-3 d-block"></i>
                        <p class="mb-0">Aucun membre pour cette tontine.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Liste des tours --}}
    <div class="col-lg-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-list-ol text-primary me-2"></i>
                    Tours
                </h5>
                <span class="badge bg-primary rounded-pill">{{ $tontine->tours->count() }}</span>
            </div>
            <div class="card-body p-0">
                @if($tontine->tours->count())
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th><i class="fas fa-hashtag me-1"></i>N°</th>
                                    <th><i class="fas fa-calendar-day me-1"></i>Date</th>
                                    <th><i class="fas fa-user me-1"></i>Bénéficiaire</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tontine->tours as $tour)
                                    <tr>
                                        <td>
                                            <span class="badge bg-primary rounded-pill">{{ $tour->numero_tour }}</span>
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($tour->date_tour)->format('d/m/Y') }}</td>
                                        <td>
                                            @if($tour->beneficiaire)
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check-circle me-1"></i>
                                                    {{ $tour->beneficiaire->nom }} {{ $tour->beneficiaire->prenom }}
                                                </span>
                                            @else
                                                <span class="text-muted">
                                                    <i class="fas fa-hourglass-half me-1"></i>
                                                    En attente
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-calendar-times fa-3x mb-3 d-block"></i>
                        <p class="mb-0">Aucun tour défini.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
