@extends('admin.app')
{{-- Layout principal admin. --}}

@section('contenu')
<div class="pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Tableau de bord</h1>
</div>

{{-- Statistiques globales (cartes de chiffres clés) --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Membres</h5>
                {{-- Nombre total de membres (calculé dans le contrôleur) --}}
                <p class="card-text display-6">{{ $totalMembres }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Tontines</h5>
                <p class="card-text display-6">{{ $totalTontines }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-info mb-3">
            <div class="card-body">
                <h5 class="card-title">Organisateurs</h5>
                <p class="card-text display-6">{{ $totalOrganisateurs }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title">Total cotisations</h5>
                <p class="card-text display-6">
                    {{ $totalCotisations }} FCFA
                </p>
            </div>
        </div>
    </div>
</div>

{{-- Statistiques de cotisations récentes --}}
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card border-secondary mb-3">
            <div class="card-body">
                <h5 class="card-title">Cotisations aujourd'hui</h5>
                <p class="card-text display-6">{{ $cotisationsAujourdHui }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-secondary mb-3">
            <div class="card-body">
                <h5 class="card-title">Cotisations cette semaine</h5>
                <p class="card-text display-6">{{ $cotisationsSemaine }}</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    {{-- Dernières cotisations enregistrées --}}
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                Dernières cotisations
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Membre</th>
                                <th>Tontine</th>
                                <th>Montant</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- On parcourt la collection $derniereCotisations,
                               déjà chargée avec les relations membre et tontine dans le contrôleur. [web:390][web:392] --}}
                            @forelse($derniereCotisations as $cotisation)
                                <tr>
                                    <td>
                                        {{ $cotisation->membre->nom ?? '-' }}
                                        {{ $cotisation->membre->prenom ?? '' }}
                                    </td>
                                    <td>{{ $cotisation->tontine->nom ?? '-' }}</td>
                                    <td>{{ $cotisation->montant }} FCFA</td>
                                    {{-- Tu peux éventuellement formater date_paiement avec Carbon comme ailleurs. --}}
                                    <td>{{ $cotisation->date_paiement }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">
                                        Aucune cotisation enregistrée.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Prochains tours à venir --}}
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                Prochains tours
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Tontine</th>
                                <th>Tour</th>
                                <th>Date</th>
                                <th>Bénéficiaire</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($toursAVenir as $tour)
                                <tr>
                                    <td>{{ $tour->tontine->nom ?? '-' }}</td>
                                    <td>{{ $tour->numero_tour }}</td>
                                    <td>{{ $tour->date_tour }}</td>
                                    <td>
                                        @if($tour->beneficiaire)
                                            {{ $tour->beneficiaire->nom }} {{ $tour->beneficiaire->prenom }}
                                        @else
                                            Non défini
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">
                                        Aucun tour à venir.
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

{{-- Tontines récemment créées --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                Tontines récentes
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Date début</th>
                                <th>Montant base</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tontinesRecentes as $tontine)
                                <tr>
                                    <td>{{ $tontine->nom }}</td>
                                    <td>{{ $tontine->date_debut }}</td>
                                    <td>{{ $tontine->montant_base }} FCFA</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">
                                        Aucune tontine trouvée.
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
@endsection
