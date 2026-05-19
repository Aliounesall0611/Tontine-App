@extends('admin.app')
{{-- Layout principal admin. --}}

@section('titre', 'Liste des tontines')
{{-- Titre pour le layout admin.app --}}

@section('contenu')
<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2 mb-0 page-title">Liste des tontines</h1>

    {{-- Bouton de création de nouvelle tontine --}}
    <a href="{{ route('tontines.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i> Créer une tontine
    </a>
</div>

{{-- Message flash de succès (création, édition, suppression) --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
            aria-label="Fermer"
        ></button>
    </div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Date début</th>
                        <th>Date fin</th>
                        <th>Fréquence</th>
                        <th>Montant base</th>
                        <th>Participants</th>
                        <th>Organisateur</th>
                        <th>Statut</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- @forelse gère le cas liste non vide et vide en même temps --}}
                    @forelse ($tontines as $item)
                        @php
                            // On convertit les dates en objets Carbon pour manipuler et formater.
                            $dateDebut  = $item->date_debut ? \Carbon\Carbon::parse($item->date_debut) : null;
                            $dateFin    = $item->date_fin ? \Carbon\Carbon::parse($item->date_fin) : null;
                            $aujourdHui = \Carbon\Carbon::today();

                            // Calcul du statut en fonction de la date de fin.
                            if ($dateFin && $dateFin->isPast()) {
                                $statutClass = 'bg-danger';
                                $statutLabel = 'Terminée';
                            } else {
                                $statutClass = 'bg-success';
                                $statutLabel = 'En cours';
                            }
                            // Exemple typique de logique métier simple directement dans la vue :
                            // une tontine avec date_fin passée est "Terminée", sinon "En cours". [web:419][web:422]
                        @endphp

                        <tr>
                            {{-- Nom de la tontine avec lien vers la page de détail --}}
                            <td class="fw-semibold">
                                <a href="{{ route('tontines.show', $item) }}">
                                    {{ $item->nom }}
                                </a>
                            </td>

                            {{-- Date de début formatée en d/m/Y --}}
                            <td>
                                {{ $dateDebut ? $dateDebut->format('d/m/Y') : '-' }}
                            </td>

                            {{-- Date de fin formatée en d/m/Y --}}
                            <td>
                                {{ $dateFin ? $dateFin->format('d/m/Y') : '-' }}
                            </td>

                            {{-- Fréquence sous forme de badge si définie --}}
                            <td>
                                @if($item->frequence)
                                    <span class="badge rounded-pill text-bg-light">
                                        {{ ucfirst($item->frequence) }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            {{-- Montant de base formaté (ex : 10 000 F CFA) --}}
                            <td>
                                {{ number_format($item->montant_base, 0, ',', ' ') }} F CFA
                            </td>

                            {{-- Nombre de participants déclaré pour la tontine --}}
                            <td>{{ $item->nbre_personne }}</td>

                            {{-- Organisateur (via relation organisateur) --}}
                            <td>
                                @if($item->organisateur)
                                    {{ $item->organisateur->nom }} {{ $item->organisateur->prenom }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            {{-- Statut visuel : En cours ou Terminée --}}
                            <td>
                                <span class="badge {{ $statutClass }}">
                                    {{ $statutLabel }}
                                </span>
                            </td>

                            {{-- Actions : voir, éditer, supprimer --}}
                            <td class="text-end">
                                {{-- Voir la tontine --}}
                                <a
                                    href="{{ route('tontines.show', $item) }}"
                                    class="btn btn-sm btn-outline-primary me-1"
                                >
                                    <i class="bi bi-eye"></i>
                                </a>

                                {{-- Modifier la tontine --}}
                                <a
                                    href="{{ route('tontines.edit', $item) }}"
                                    class="btn btn-sm btn-outline-warning me-1"
                                >
                                    <i class="bi bi-pencil"></i>
                                </a>

                                {{-- Supprimer la tontine --}}
                                <form
                                    action="{{ route('tontines.destroy', $item) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Supprimer cette tontine ?');"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        {{-- Cas où il n’y a aucune tontine en base --}}
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                Aucune tontine pour le moment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination : on n’affiche les links que si $tontines est un paginator --}}
    @if($tontines instanceof \Illuminate\Contracts\Pagination\Paginator)
        <div class="card-footer bg-white border-0">
            <div class="d-flex justify-content-end">
                {{ $tontines->links() }}
                {{-- links() génère automatiquement les liens de pagination. [web:423][web:425] --}}
            </div>
        </div>
    @endif
</div>
@endsection
