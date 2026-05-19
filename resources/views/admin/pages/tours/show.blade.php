@extends('admin.app')
{{-- Layout principal admin. --}}

@section('titre', 'Détail tour')
{{-- Titre pour le layout admin.app --}}

@section('contenu')
<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-4 border-bottom">
    <div>
        <h1 class="h2 mb-0 page-title">
            Tour n°{{ $tour->numero_tour }}
        </h1>
        <div class="text-muted small mt-1">
            {{-- Accès à la tontine liée via la relation Tour::tontine --}}
            Tontine : {{ $tour->tontine->nom ?? '-' }}
        </div>
    </div>

    <div class="d-flex gap-2">
        <a
            href="{{ route('tours.index') }}"
            class="btn btn-outline-secondary btn-sm"
        >
            <i class="bi bi-arrow-left-circle me-1"></i> Retour à la liste
        </a>
        @if (Route::has('tours.edit'))
            <a
                href="{{ route('tours.edit', $tour) }}"
                class="btn btn-primary btn-sm"
            >
                <i class="bi bi-pencil-square me-1"></i> Modifier
            </a>
        @endif
    </div>
</div>

<div class="row g-3 mb-4">
    {{-- Carte infos du tour --}}
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 hero-panel">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="bi bi-info-circle me-1"></i> Informations du tour
                </h5>
                <span class="badge rounded-pill text-bg-primary">
                    #{{ $tour->numero_tour }}
                </span>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-5 text-muted">Numéro</dt>
                    <dd class="col-sm-7">{{ $tour->numero_tour }}</dd>

                    <dt class="col-sm-5 text-muted">Date</dt>
                    <dd class="col-sm-7">
                        @if($tour->date_tour)
                            {{ \Carbon\Carbon::parse($tour->date_tour)->format('d/m/Y') }}
                        @else
                            <span class="text-muted">Non définie</span>
                        @endif
                        {{-- Usage classique de Carbon dans Blade pour formater la date du tour. [web:419][web:445] --}}
                    </dd>

                    <dt class="col-sm-5 text-muted">Créé le</dt>
                    <dd class="col-sm-7">
                        {{ $tour->created_at?->format('d/m/Y H:i') ?? '-' }}
                    </dd>
                </dl>
            </div>
        </div>
    </div>

    {{-- Carte tontine liée --}}
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="bi bi-piggy-bank me-1"></i> Tontine associée
                </h5>
            </div>
            <div class="card-body d-flex flex-column justify-content-between">
                @if($tour->tontine)
                    <div>
                        <h5 class="mb-1">
                            {{ $tour->tontine->nom }}
                        </h5>
                        <div class="text-muted small mb-2">
                            @if($tour->tontine->date_debut)
                                <i class="bi bi-calendar3 me-1"></i>
                                Début :
                                {{ \Carbon\Carbon::parse($tour->tontine->date_debut)->format('d/m/Y') }}
                            @endif
                        </div>

                        <dl class="row mb-0 small">
                            <dt class="col-6 text-muted">Montant base</dt>
                            <dd class="col-6 mb-1">
                                {{ number_format($tour->tontine->montant_base, 0, ',', ' ') }} F CFA
                            </dd>

                            <dt class="col-6 text-muted">Participants</dt>
                            <dd class="col-6 mb-1">
                                {{ $tour->tontine->nbre_personne }}
                            </dd>

                            <dt class="col-6 text-muted">Montant total</dt>
                            <dd class="col-6 mb-1">
                                {{ number_format($tour->tontine->montant_total, 0, ',', ' ') }} F CFA
                            </dd>
                        </dl>
                    </div>

                    <div class="mt-3">
                        <a
                            href="{{ route('tontines.show', $tour->tontine) }}"
                            class="btn btn-outline-primary btn-sm"
                        >
                            <i class="bi bi-eye me-1"></i> Voir la tontine
                        </a>
                    </div>
                @else
                    <p class="text-muted mb-0">
                        Aucune tontine associée à ce tour.
                    </p>
                @endif
            </div>
        </div>
    </div>

    {{-- Carte bénéficiaire --}}
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="bi bi-person-check me-1"></i> Bénéficiaire
                </h5>
            </div>
            <div class="card-body d-flex flex-column justify-content-center">
                @if($tour->beneficiaire)
                    <h5 class="mb-1">
                        {{ $tour->beneficiaire->nom }} {{ $tour->beneficiaire->prenom }}
                    </h5>
                    <div class="text-muted mb-2">
                        <i class="bi bi-telephone me-1"></i>
                        {{ $tour->beneficiaire->telephone ?: '-' }}
                    </div>
                    <div class="text-muted small">
                        <strong>CNI :</strong> {{ $tour->beneficiaire->cni ?: '-' }}
                    </div>
                @else
                    <p class="text-muted mb-0">
                        Aucun bénéficiaire défini pour ce tour.
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <a
        href="{{ route('tours.index') }}"
        class="btn btn-secondary btn-sm"
    >
        <i class="bi bi-arrow-left-circle me-1"></i> Retour à la liste des tours
    </a>
</div>
@endsection
