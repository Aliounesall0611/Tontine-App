@extends('admin.app')
{{-- Layout principal de l’admin, pour une interface cohérente. --}}

@section('titre', 'Liste des organisateurs')
{{-- Titre injecté dans le layout admin.app --}}

@section('contenu')
<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2 mb-0 page-title">Liste des organisateurs</h1>

    {{-- Bouton pour aller au formulaire de création d’un organisateur --}}
    <a href="{{ route('organisateurs.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus-circle me-1"></i> Ajouter un organisateur
    </a>
</div>

{{-- Message flash de succès (création, mise à jour, suppression).
   Côté contrôleur, on utilise généralement :
   return redirect()->route(...)->with('success', 'Message...');
   pour alimenter session('success'). [web:352][web:386] --}}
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
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Téléphone</th>
                        <th>CNI</th>
                        <th>Adresse</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- @forelse permet de gérer à la fois le cas "avec données"
                       et le cas "liste vide" dans le même bloc. --}}
                    @forelse($organisateurs as $org)
                        <tr>
                            <td class="fw-semibold">{{ $org->nom }}</td>
                            <td>{{ $org->prenom }}</td>
                            <td>{{ $org->telephone }}</td>
                            <td>{{ $org->cni }}</td>
                            <td>{{ $org->adresse }}</td>
                            <td class="text-end">
                                {{-- Bouton détails : route organisateurs.show --}}
                                <a
                                    href="{{ route('organisateurs.show', $org) }}"
                                    class="btn btn-sm btn-outline-primary me-1"
                                >
                                    <i class="fas fa-eye"></i>
                                </a>

                                {{-- Bouton éditer : route organisateurs.edit --}}
                                <a
                                    href="{{ route('organisateurs.edit', $org) }}"
                                    class="btn btn-sm btn-outline-warning me-1"
                                >
                                    <i class="fas fa-pencil-alt"></i>
                                </a>

                                {{-- Formulaire de suppression :
                                   - méthode POST
                                   - @method('DELETE') pour appeler la route destroy du resource controller
                                   - confirmation JS pour éviter les suppressions accidentelles. [web:367][web:388] --}}
                                <form
                                    action="{{ route('organisateurs.destroy', $org) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Supprimer cet organisateur ?');"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        {{-- Cas où il n’y a aucun organisateur en base --}}
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Aucun organisateur pour le moment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
