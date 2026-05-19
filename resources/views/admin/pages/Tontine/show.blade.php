@extends('admin.app')
{{-- Layout principal admin. --}}

@section('titre', 'Détail de la tontine')
{{-- Titre pour le layout admin.app --}}

@section('contenu')
@php
    // On prépare les objets Carbon pour la date de début et de fin.
    $dateDebut = $tontine->date_debut ? \Carbon\Carbon::parse($tontine->date_debut) : null;
    $dateFin   = $tontine->date_fin ? \Carbon\Carbon::parse($tontine->date_fin) : null;

    // Calcul du statut de la tontine (en cours ou terminée) en fonction de la date de fin.
    if ($dateFin && $dateFin->isPast()) {
        $statutClass = 'bg-danger';
        $statutLabel = 'Terminée';
    } else {
        $statutClass = 'bg-success';
        $statutLabel = 'En cours';
    }
    // C’est un bon exemple d’utilisation de Carbon directement dans la vue
    // pour la présentation (sans logique métier trop lourde). [web:398][web:422]
@endphp

<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-4 border-bottom">
    <div>
        <h1 class="h2 mb-0 page-title">
            Tontine : {{ $tontine->nom }}
            <span class="badge {{ $statutClass }} ms-2">{{ $statutLabel }}</span>
        </h1>
        <div class="text-muted small mt-1">
            Créée le {{ $tontine->created_at?->format('d/m/Y') ?? '-' }}
        </div>
    </div>

    <div class="d-flex gap-2">
        <a
            href="{{ route('tontines.index') }}"
            class="btn btn-outline-secondary btn-sm"
        >
            <i class="bi bi-arrow-left-circle me-1"></i> Retour à la liste
        </a>
        <a
            href="{{ route('tontines.edit', $tontine) }}"
            class="btn btn-primary btn-sm"
        >
            <i class="bi bi-pencil-square me-1"></i> Modifier
        </a>
    </div>
</div>

{{-- Ligne 1 : infos générales + prochain bénéficiaire --}}
<div class="row g-3 mb-4">
    {{-- Carte : informations générales de la tontine --}}
    <div class="col-lg-6 d-flex">
        <div class="card shadow-sm border-0 w-100 h-100">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="bi bi-info-circle me-1"></i> Informations générales
                </h5>
                <span class="badge text-bg-primary">
                    {{ $tontine->nbre_personne }} participant(s)
                </span>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-5 text-muted">Organisateur</dt>
                    <dd class="col-sm-7">
                        {{ $tontine->organisateur->nom ?? '-' }}
                        {{ $tontine->organisateur->prenom ?? '' }}
                    </dd>

                    <dt class="col-sm-5 text-muted">Date de début</dt>
                    <dd class="col-sm-7">
                        {{ $dateDebut ? $dateDebut->format('d/m/Y') : '-' }}
                    </dd>

                    <dt class="col-sm-5 text-muted">Date de fin</dt>
                    <dd class="col-sm-7">
                        {{ $dateFin ? $dateFin->format('d/m/Y') : '-' }}
                    </dd>

                    <dt class="col-sm-5 text-muted">Fréquence</dt>
                    <dd class="col-sm-7">
                        {{ $tontine->frequence ? ucfirst($tontine->frequence) : '-' }}
                    </dd>

                    <dt class="col-sm-5 text-muted">Montant de base</dt>
                    <dd class="col-sm-7">
                        {{ number_format($tontine->montant_base, 0, ',', ' ') }} F CFA
                    </dd>

                    <dt class="col-sm-5 text-muted">Montant total</dt>
                    <dd class="col-sm-7 fw-semibold">
                        {{ number_format($tontine->montant_total, 0, ',', ' ') }} F CFA
                    </dd>

                    <dt class="col-sm-5 text-muted">Taux</dt>
                    <dd class="col-sm-7">
                        {{ $tontine->taux }} %
                        @if($tontine->montant_taux)
                            <span class="text-muted">
                                ({{ number_format($tontine->montant_taux, 0, ',', ' ') }} F CFA)
                            </span>
                        @endif
                    </dd>
                </dl>

                @if($tontine->description)
                    <hr>
                    <h6 class="text-muted mb-1">
                        <i class="bi bi-file-earmark-text me-1"></i> Description
                    </h6>
                    <p class="mb-0">{{ $tontine->description }}</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Carte : prochain bénéficiaire (donnée calculée dans le contrôleur) --}}
    <div class="col-lg-6 d-flex">
        <div class="card shadow-sm border-0 w-100 h-100">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="bi bi-person-check me-1"></i> Prochain bénéficiaire
                </h5>
                @if($prochainBeneficiaire)
                    <span class="badge text-bg-success">Proposé</span>
                @endif
            </div>
            <div class="card-body d-flex flex-column justify-content-center">
                @if($prochainBeneficiaire)
                    <p class="mb-1 text-muted">Membre n'ayant pas encore bénéficié :</p>
                    <h4 class="mb-0">
                        {{ $prochainBeneficiaire->nom }} {{ $prochainBeneficiaire->prenom }}
                    </h4>
                    <div class="text-muted mt-1">
                        <i class="bi bi-telephone me-1"></i>
                        {{ $prochainBeneficiaire->telephone }}
                    </div>
                @else
                    <p class="text-muted mb-0">
                        Aucun bénéficiaire trouvé (aucun membre dans la tontine).
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Ligne 2 : membres + planning des tours --}}
<div class="row g-3 mb-4">
    {{-- Carte : liste des membres de la tontine --}}
    <div class="col-lg-6 d-flex">
        <div class="card shadow-sm border-0 w-100 h-100">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="bi bi-people me-1"></i> Membres de la tontine
                </h5>
                <span class="badge rounded-pill text-bg-secondary">
                    {{ $tontine->membres->count() }} membre(s)
                </span>
            </div>
            <div class="card-body">
                @if($tontine->membres->count())
                    <ul class="list-group list-group-flush">
                        {{-- On parcourt la relation membres définie dans le modèle Tontine.
                           Exemple classique d’accès aux relations Eloquent dans Blade. [web:391][web:392] --}}
                        @foreach($tontine->membres as $membre)
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $membre->nom }} {{ $membre->prenom }}</strong><br>
                                    <span class="text-muted small">
                                        <i class="bi bi-telephone me-1"></i>
                                        {{ $membre->telephone }}
                                    </span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted mb-0">
                        Aucun membre inscrit pour le moment.
                    </p>
                @endif
            </div>
        </div>
    </div>

    {{-- Carte : planning des tours --}}
    <div class="col-lg-6 d-flex">
        <div class="card shadow-sm border-0 w-100 h-100">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="bi bi-calendar3 me-1"></i> Planning des tours
                </h5>
                @if($tontine->tours->count())
                    <span class="badge rounded-pill text-bg-info">
                        {{ $tontine->tours->count() }} tour(s)
                    </span>
                @endif
            </div>
            <div class="card-body">
                @if($tontine->tours->count())
                    <div class="table-responsive small">
                        <table class="table table-striped table-sm align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Bénéficiaire</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- On parcourt la relation tours, et pour chaque tour
                                   on accède au bénéficiaire via la relation Tour::beneficiaire. [web:390][web:429] --}}
                                @foreach($tontine->tours as $tour)
                                    <tr>
                                        <td class="fw-semibold">{{ $tour->numero_tour }}</td>
                                        <td>
                                            @if($tour->date_tour)
                                                {{ \Carbon\Carbon::parse($tour->date_tour)->format('d/m/Y') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @if($tour->beneficiaire)
                                                {{ $tour->beneficiaire->nom }} {{ $tour->beneficiaire->prenom }}
                                            @else
                                                <span class="text-muted">Non défini</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted mb-0">
                        Aucun tour défini pour l’instant.
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
