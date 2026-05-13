@extends('admin.app')

@section('titre', 'Détails du membre')

@section('contenu')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center pt-3 pb-2 mb-4 border-bottom">
    <div>
        <h1 class="h2 mb-1">Détails du membre</h1>
        <p class="text-muted mb-0">Fiche complète et historique des cotisations.</p>
    </div>
    <a href="{{ route('membres.index') }}" class="btn btn-outline-secondary mt-3 mt-md-0">Retour à la liste</a>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header border-0 bg-white">
                <h5 class="mb-0">Informations personnelles</h5>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-5 text-secondary">Nom complet</dt>
                    <dd class="col-7">{{ $membre->nom }} {{ $membre->prenom }}</dd>

                    <dt class="col-5 text-secondary">Email</dt>
                    <dd class="col-7">{{ $membre->email }}</dd>

                    <dt class="col-5 text-secondary">Téléphone</dt>
                    <dd class="col-7">{{ $membre->telephone }}</dd>

                    <dt class="col-5 text-secondary">CNI</dt>
                    <dd class="col-7">{{ $membre->cni }}</dd>

                    <dt class="col-5 text-secondary">Adresse</dt>
                    <dd class="col-7">{{ $membre->adresse ?? 'Non renseignée' }}</dd>

                    <dt class="col-5 text-secondary">Date de naissance</dt>
                    <dd class="col-7">{{ $membre->date_naissance ?? 'Non renseignée' }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header border-0 bg-white">
                <h5 class="mb-0">Affiliation tontine</h5>
            </div>
            <div class="card-body">
                <p class="mb-2"><strong>Tontine :</strong> {{ $membre->tontine?->nom ?? 'Aucune tontine associée' }}</p>
                @if($membre->tontine)
                    <p class="mb-1"><strong>Montant de base :</strong> {{ $membre->tontine->montant_base }} FCFA</p>
                    <p class="mb-1"><strong>Date de début :</strong> {{ $membre->tontine->date_debut }}</p>
                    <p class="mb-0"><strong>Organisateur :</strong> {{ $membre->tontine->organisateur?->nom ?? 'Non défini' }}</p>
                @else
                    <p class="mb-0 text-muted">Aucune tontine attachée à ce profil.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header border-0 bg-white">
        <h5 class="mb-0">Cotisations</h5>
    </div>
    <div class="card-body p-0">
        @if($membre->cotisations->count())
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Date de paiement</th>
                            <th>Montant</th>
                            <th>Tontine</th>
                            <th>Tour</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($membre->cotisations as $cotisation)
                            <tr>
                                <td>{{ $cotisation->date_paiement }}</td>
                                <td>{{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA</td>
                                <td>{{ $cotisation->tontine->nom ?? '—' }}</td>
                                <td>
                                    @if($cotisation->tour)
                                        Tour {{ $cotisation->tour->numero_tour }}
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-4 text-muted">Aucune cotisation pour ce membre.</div>
        @endif
    </div>
</div>
@endsection
