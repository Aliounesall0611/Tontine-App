@extends('layouts.app')

@section('title', 'Gestion des organisateurs')
@section('page-title', 'Organisateurs')
@section('page-subtitle', 'Gestion des organisateurs de la plateforme')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-users-cog me-2"></i> Liste des organisateurs</span>
        <div>
            <a href="{{ route('admin.organisateurs.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Nouvel organisateur
            </a>
            <span class="badge bg-primary ms-2">{{ $organisateurs->total() ?? 0 }} organisateurs</span>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Tontines</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($organisateurs as $index => $org)
                    <tr>
                        <td>{{ $organisateurs->firstItem() + $index }}</td>
                        <td><strong>{{ $org->prenom }} {{ $org->nom }}</strong></td>
                        <td>
                            @if($org->user)
                                {{ $org->user->email }}
                            @else
                                <span class="text-muted">N/A</span>
                                <span class="badge bg-warning ms-1">Sans compte</span>
                            @endif
                        </td>
                        <td>{{ $org->telephone }}</td>
                        <td>
                            <span class="badge bg-info">{{ $org->tontines()->count() }}</span>
                        </td>
                        <td>{{ $org->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <!-- Bouton Voir détails -->
                                <a href="{{ route('admin.organisateurs.show', $org) }}"
                                   class="btn btn-info" title="Voir détails">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <!-- Bouton Modifier -->
                                <a href="{{ route('admin.organisateurs.edit', $org) }}"
                                   class="btn btn-primary" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <!-- Bouton Supprimer -->
                                <form action="{{ route('admin.organisateurs.destroy', $org) }}"
                                      method="POST"
                                      onsubmit="return confirm('Supprimer cet organisateur ?')"
                                      style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            <i class="fas fa-users-cog fa-3x d-block mb-3"></i>
                            <p class="fs-5">Aucun organisateur enregistré</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">
        {{ $organisateurs->links() }}
    </div>
</div>
@endsection
