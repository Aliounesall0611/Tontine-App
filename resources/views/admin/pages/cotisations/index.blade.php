@extends('admin.app')
{{-- On utilise le layout principal de l’admin pour garder une mise en page cohérente. --}}

@section('titre', 'Liste des cotisations')
{{-- Titre de la page pour le layout admin.app --}}

@section('contenu')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center pt-3 pb-2 mb-4 border-bottom">
    <div>
        <h1 class="h2 mb-1">Liste des cotisations</h1>
        <p class="text-muted mb-0">
            Gérez toutes les cotisations de vos tontines.
        </p>
    </div>
    {{-- Bouton de création d’une nouvelle cotisation --}}
    <a href="{{ route('cotisations.create') }}" class="btn btn-primary btn-sm mt-3 mt-md-0">
        <i class="fas fa-plus-circle me-1"></i> Nouvelle cotisation
    </a>
</div>

{{-- Message de succès après une action (création, mise à jour, suppression).
   Le contrôleur doit faire : return redirect()->route(...)->with('success', 'Message...');
   pour que session('success') soit disponible ici. [web:352][web:358] --}}
@if (session('success'))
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
        {{-- Si on a au moins une cotisation, on affiche le tableau --}}
        @if($cotisations->count())
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Membre</th>
                            <th>Tontine</th>
                            <th>Tour</th>
                            <th>Montant</th>
                            <th>Date paiement</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cotisations as $cotisation)
                            <tr>
                                {{-- Nom du membre (si la relation existe) --}}
                                <td>
                                    {{ $cotisation->membre->nom ?? '—' }}
                                    {{ $cotisation->membre->prenom ?? '' }}
                                </td>

                                {{-- Nom de la tontine liée à la cotisation --}}
                                <td>{{ $cotisation->tontine->nom ?? '—' }}</td>

                                {{-- Tour associé (optionnel) --}}
                                <td>
                                    @if($cotisation->tour)
                                        Tour {{ $cotisation->tour->numero_tour }}
                                    @else
                                        —
                                    @endif
                                </td>

                                {{-- Montant formaté (ex: 10 000 FCFA) --}}
                                <td>
                                    {{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA
                                </td>

                                {{-- Date de paiement formatée en jour/mois/année --}}
                                <td>
                                    @if($cotisation->date_paiement)
                                        {{ \Carbon\Carbon::parse($cotisation->date_paiement)->format('d/m/Y') }}
                                    @else
                                        —
                                    @endif
                                </td>

                                {{-- Actions : voir, éditer, supprimer --}}
                                <td class="text-end">
                                    {{-- Afficher les détails de la cotisation --}}
                                    <a
                                        href="{{ route('cotisations.show', $cotisation) }}"
                                        class="btn btn-sm btn-outline-primary me-1"
                                    >
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    {{-- Modifier la cotisation --}}
                                    <a
                                        href="{{ route('cotisations.edit', $cotisation) }}"
                                        class="btn btn-sm btn-outline-warning me-1"
                                    >
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>

                                    {{-- Supprimer la cotisation :
                                       - formulaire en méthode POST
                                       - @method('DELETE') pour envoyer une requête DELETE
                                       - confirmation JavaScript avant d’envoyer. --}}
                                    <form
                                        action="{{ route('cotisations.destroy', $cotisation) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Supprimer cette cotisation ?');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            {{-- Message affiché s’il n’y a aucune cotisation en base --}}
            <div class="p-4 text-muted">
                Aucune cotisation pour le moment.
            </div>
        @endif
    </div>
</div>

{{-- Pagination (links()) seulement si nécessaire.
   hasPages() permet d’éviter d’afficher la barre de pagination
   quand il n’y a qu’une seule page. [web:357][web:359] --}}
@if($cotisations->hasPages())
    <div class="mt-3 d-flex justify-content-end">
        {{ $cotisations->links() }}
    </div>
@endif
@endsection
