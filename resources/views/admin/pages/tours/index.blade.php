@extends('admin.app')
{{-- Layout principal admin. --}}

@section('titre', 'Liste des tours')
{{-- Titre de la page pour le layout admin.app --}}

@section('contenu')
<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-4 border-bottom">
    <h1 class="h2 mb-0 page-title">Liste des tours</h1>

    {{-- Bouton pour créer un nouveau tour --}}
    <a href="{{ route('tours.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus-circle me-1"></i> Nouveau tour
    </a>
</div>

{{-- Message flash de succès (création, édition, suppression) --}}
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
        @if($tours->count())
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tontine</th>
                            <th>Numéro de tour</th>
                            <th>Date</th>
                            <th>Bénéficiaire</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Liste des tours --}}
                        @forelse($tours as $tour)
                            <tr>
                                {{-- Nom de la tontine liée (relation Tour::tontine) --}}
                                <td>{{ $tour->tontine->nom ?? '-' }}</td>

                                {{-- Numéro de tour (ordre dans la tontine) --}}
                                <td class="fw-semibold">{{ $tour->numero_tour }}</td>

                                {{-- Date du tour, formatée en d/m/Y avec Carbon si définie --}}
                                <td>
                                    @if($tour->date_tour)
                                        {{ \Carbon\Carbon::parse($tour->date_tour)->format('d/m/Y') }}
                                    @else
                                        —
                                    @endif
                                    {{-- Formatage de dates en Blade via Carbon, comme pour les autres vues. [web:394][web:398] --}}
                                </td>

                                {{-- Bénéficiaire (relation Tour::beneficiaire) --}}
                                <td>
                                    @if($tour->beneficiaire)
                                        {{ $tour->beneficiaire->nom }} {{ $tour->beneficiaire->prenom }}
                                    @else
                                        <span class="text-muted">Non défini</span>
                                    @endif
                                </td>

                                {{-- Actions CRUD sur le tour --}}
                                <td class="text-end">
                                    {{-- Voir le tour (si tu fais une page show ou un détail plus tard) --}}
                                    <a
                                        href="{{ route('tours.show', $tour) }}"
                                        class="btn btn-sm btn-outline-primary me-1"
                                    >
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    {{-- Modifier le tour --}}
                                    <a
                                        href="{{ route('tours.edit', $tour) }}"
                                        class="btn btn-sm btn-outline-warning me-1"
                                    >
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>

                                    {{-- Supprimer le tour --}}
                                    <form
                                        action="{{ route('tours.destroy', $tour) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Supprimer ce tour ?');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            class="btn btn-sm btn-outline-danger"
                                            type="submit"
                                        >
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Aucun tour pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @else
            {{-- Cas où il n’y a aucun tour en base --}}
            <div class="p-4 text-muted">
                Aucun tour pour le moment.
            </div>
        @endif
    </div>
</div>
@endsection
