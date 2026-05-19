@extends('admin.app')
{{-- Layout principal de l’admin. --}}

@section('titre', 'Détail organisateur')
{{-- Titre injecté dans le layout admin.app --}}

@section('contenu')
<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-4 border-bottom">
    <div>
        <h1 class="h2 mb-0 page-title">
            Organisateur : {{ $organisateur->nom }} {{ $organisateur->prenom }}
        </h1>
        <div class="text-muted small mt-1">
            {{-- Affichage de la date de création de l’enregistrement, formatée en d/m/Y.
               L’opérateur ?-> permet de gérer le cas où created_at serait null. [web:394][web:398] --}}
            Créé le {{ $organisateur->created_at?->format('d/m/Y') ?? '-' }}
        </div>
    </div>

    <div class="d-flex gap-2">
        {{-- Retour à la liste des organisateurs --}}
        <a
            href="{{ route('organisateurs.index') }}"
            class="btn btn-outline-secondary btn-sm"
        >
            <i class="bi bi-arrow-left-circle me-1"></i> Retour à la liste
        </a>

        {{-- Bouton modifier, seulement si la route existe --}}
        @if (Route::has('organisateurs.edit'))
            <a
                href="{{ route('organisateurs.edit', $organisateur) }}"
                class="btn btn-primary btn-sm"
            >
                <i class="bi bi-pencil-square me-1"></i> Modifier
            </a>
        @endif
    </div>
</div>

<div class="row g-3 mb-4">
    {{-- Carte : informations personnelles de l’organisateur --}}
    <div class="col-lg-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="bi bi-person-circle me-1"></i> Informations personnelles
                </h5>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-5 text-muted">Nom</dt>
                    <dd class="col-sm-7">{{ $organisateur->nom }}</dd>

                    <dt class="col-sm-5 text-muted">Prénom</dt>
                    <dd class="col-sm-7">{{ $organisateur->prenom }}</dd>

                    <dt class="col-sm-5 text-muted">Téléphone</dt>
                    <dd class="col-sm-7">
                        <i class="bi bi-telephone me-1"></i>
                        {{ $organisateur->telephone ?: '-' }}
                    </dd>

                    <dt class="col-sm-5 text-muted">CNI</dt>
                    <dd class="col-sm-7">{{ $organisateur->cni ?: '-' }}</dd>

                    <dt class="col-sm-5 text-muted">Adresse</dt>
                    <dd class="col-sm-7">{{ $organisateur->adresse ?: '-' }}</dd>

                    <dt class="col-sm-5 text-muted">Date de naissance</dt>
                    <dd class="col-sm-7">
                        @if($organisateur->date_naissance)
                            {{ \Carbon\Carbon::parse($organisateur->date_naissance)->format('d/m/Y') }}
                        @else
                            -
                        @endif
                        {{-- Utilisation de Carbon pour formater la date dans la vue. [web:394][web:398] --}}
                    </dd>
                </dl>
            </div>
        </div>
    </div>

    {{-- Carte : résumé de l’activité de tontines de cet organisateur --}}
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 hero-panel">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="bi bi-graph-up me-1"></i> Activité de tontines
                </h5>
                <span class="badge rounded-pill text-bg-primary">
                    {{ $organisateur->tontines->count() }} tontine(s)
                </span>
            </div>
            <div class="card-body d-flex flex-column justify-content-center">
                @if($organisateur->tontines->count())
                    <p class="mb-1 text-muted">
                        Dernière tontine créée :
                    </p>

                    @php
                        // On récupère la dernière tontine créée en triant par created_at décroissant.
                        $derniere = $organisateur->tontines->sortByDesc('created_at')->first();
                    @endphp

                    <h5 class="mb-0">
                        {{ $derniere->nom }}
                    </h5>
                    <div class="text-muted mt-1">
                        <i class="bi bi-calendar3 me-1"></i>
                        Début le
                        @if($derniere->date_debut)
                            {{ \Carbon\Carbon::parse($derniere->date_debut)->format('d/m/Y') }}
                        @else
                            -
                        @endif
                    </div>
                    <div class="text-muted small mt-1">
                        Montant base :
                        {{ number_format($derniere->montant_base, 0, ',', ' ') }} F CFA
                    </div>
                @else
                    <p class="text-muted mb-0">
                        Aucune tontine créée par cet organisateur pour le moment.
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Tableau : liste détaillée des tontines de cet organisateur --}}
<div class="card shadow-sm border-0">
    <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
            <i class="bi bi-list-ul me-1"></i> Tontines organisées
        </h5>
        @if($organisateur->tontines->count())
            <span class="badge rounded-pill text-bg-secondary">
                {{ $organisateur->tontines->count() }} enregistrement(s)
            </span>
        @endif
    </div>
    <div class="card-body">
        @if($organisateur->tontines->count())
            <div class="table-responsive small">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Date de début</th>
                            <th>Montant base</th>
                            <th>Participants</th>
                            <th>Montant total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- On parcourt la relation tontines de l’organisateur.
                           Cette relation doit être définie dans le modèle Organisateur
                           (ex: public function tontines() { return $this->hasMany(Tontine::class); }). [web:392][web:395] --}}
                        @foreach($organisateur->tontines as $tontine)
                            <tr>
                                <td class="fw-semibold">
                                    <a href="{{ route('tontines.show', $tontine) }}">
                                        {{ $tontine->nom }}
                                    </a>
                                </td>
                                <td>
                                    @if($tontine->date_debut)
                                        {{ \Carbon\Carbon::parse($tontine->date_debut)->format('d/m/Y') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    {{ number_format($tontine->montant_base, 0, ',', ' ') }} F CFA
                                </td>
                                <td>{{ $tontine->nbre_personne }}</td>
                                <td>
                                    {{ number_format($tontine->montant_total, 0, ',', ' ') }} F CFA
                                </td>
                                <td class="text-end">
                                    <a
                                        href="{{ route('tontines.show', $tontine) }}"
                                        class="btn btn-outline-primary btn-sm"
                                    >
                                        <i class="bi bi-eye me-1"></i> Détails
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted mb-0">
                Aucune tontine pour cet organisateur.
            </p>
        @endif
    </div>
</div>
@endsection
