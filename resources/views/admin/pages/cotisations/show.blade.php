@extends('admin.app')
{{-- Layout principal de l’admin, pour garder la même structure visuelle. --}}

@section('titre', 'Détails de la cotisation')
{{-- Titre de la page pour le layout admin.app --}}

@section('contenu')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center pt-3 pb-2 mb-4 border-bottom">
    <div>
        <h1 class="h2 mb-1">Détails de la cotisation</h1>
        <p class="text-muted mb-0">
            Fiche complète de la cotisation enregistrée.
        </p>
    </div>
    {{-- Bouton pour revenir à la liste des cotisations --}}
    <a
        href="{{ route('cotisations.index') }}"
        class="btn btn-outline-secondary mt-3 mt-md-0"
    >
        Retour à la liste
    </a>
</div>

<div class="row g-4 mb-4">
    {{-- Bloc : informations principales de la cotisation --}}
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0">Informations de la cotisation</h5>
            </div>
            <div class="card-body">
                {{-- dl/dt/dd : liste de définition pour afficher des paires libellé / valeur --}}
                <dl class="row mb-0">
                    <dt class="col-5 text-secondary">Montant</dt>
                    <dd class="col-7">
                        {{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA
                    </dd>

                    <dt class="col-5 text-secondary">Date paiement</dt>
                    <dd class="col-7">
                        {{ $cotisation->date_paiement }}
                        {{-- Tu pourrais aussi formater ici avec Carbon si besoin,
                           comme dans la liste (d/m/Y). --}}
                    </dd>

                    <dt class="col-5 text-secondary">Tontine</dt>
                    <dd class="col-7">
                        {{ $cotisation->tontine->nom ?? '—' }}
                    </dd>

                    <dt class="col-5 text-secondary">Membre</dt>
                    <dd class="col-7">
                        {{ $cotisation->membre->nom ?? '—' }}
                        {{ $cotisation->membre->prenom ?? '' }}
                    </dd>

                    <dt class="col-5 text-secondary">Tour</dt>
                    <dd class="col-7">
                        @if($cotisation->tour)
                            Tour {{ $cotisation->tour->numero_tour }}
                        @else
                            —
                        @endif
                    </dd>
                </dl>
            </div>
        </div>
    </div>

    {{-- Bloc : actions rapides sur cette cotisation --}}
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0">Actions</h5>
            </div>
            <div class="card-body">
                {{-- Lien vers le formulaire d’édition --}}
                <a
                    href="{{ route('cotisations.edit', $cotisation) }}"
                    class="btn btn-warning mb-2 w-100"
                >
                    Modifier cette cotisation
                </a>

                {{-- Formulaire de suppression avec confirmation JS.
                   Méthode DELETE via @method('DELETE'), car HTML ne supporte pas DELETE directement. [web:367][web:369] --}}
                <form
                    action="{{ route('cotisations.destroy', $cotisation) }}"
                    method="POST"
                    onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette cotisation ?');"
                >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger w-100">
                        Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Bloc : détails du membre associé --}}
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0">Informations du membre</h5>
            </div>
            <div class="card-body">
                @if($cotisation->membre)
                    <p class="mb-2">
                        <strong>Nom :</strong>
                        {{ $cotisation->membre->nom }} {{ $cotisation->membre->prenom }}
                    </p>
                    <p class="mb-2">
                        <strong>Email :</strong>
                        {{ $cotisation->membre->email ?? 'Non renseigné' }}
                    </p>
                    <p class="mb-0">
                        <strong>Téléphone :</strong>
                        {{ $cotisation->membre->telephone ?? 'Non renseigné' }}
                    </p>
                @else
                    <p class="mb-0 text-muted">
                        Aucun membre associé.
                    </p>
                @endif
            </div>
        </div>
    </div>

    {{-- Bloc : détails de la tontine associée --}}
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0">Informations de la tontine</h5>
            </div>
            <div class="card-body">
                @if($cotisation->tontine)
                    <p class="mb-2">
                        <strong>Nom :</strong>
                        {{ $cotisation->tontine->nom }}
                    </p>
                    <p class="mb-2">
                        <strong>Montant de base :</strong>
                        {{ number_format($cotisation->tontine->montant_base, 0, ',', ' ') }} FCFA
                    </p>
                    <p class="mb-0">
                        <strong>Organisateur :</strong>
                        {{ $cotisation->tontine->organisateur->nom ?? 'Non défini' }}
                    </p>
                @else
                    <p class="mb-0 text-muted">
                        Aucune tontine associée.
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
