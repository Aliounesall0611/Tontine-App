@extends('layouts.app')

@section('title', 'Mes membres')
@section('page-title', 'Mes membres')
@section('page-subtitle', 'Gestion de vos membres')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-users me-2"></i> Liste de mes membres</span>
        <div>
            <a href="{{ route('organisateur.membres.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Nouveau membre
            </a>
            <span class="badge bg-primary ms-2">{{ $membres->total() ?? 0 }} membres</span>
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
                    @forelse($membres as $index => $membre)
                    <tr>
                        <td>{{ $membres->firstItem() + $index }}</td>
                        <td><strong>{{ $membre->prenom }} {{ $membre->nom }}</strong></td>
                        <td>{{ $membre->email }}</td>
                        <td>{{ $membre->telephone }}</td>
                        <td>
                            <span class="badge bg-info">{{ $membre->tontines()->count() }}</span>
                        </td>
                        <td>{{ $membre->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <!-- Bouton Voir détails -->
                                <a href="{{ route('organisateur.membres.show', $membre) }}"
                                   class="btn btn-info" title="Voir détails">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <!-- Bouton Modifier -->
                                <a href="{{ route('organisateur.membres.edit', $membre) }}"
                                   class="btn btn-primary" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <!-- Bouton Supprimer -->
                                <form action="{{ route('organisateur.membres.destroy', $membre) }}"
                                      method="POST"
                                      onsubmit="return confirm('Supprimer ce membre ?')"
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
                            <i class="fas fa-users fa-3x d-block mb-3"></i>
                            <p class="fs-5">Aucun membre enregistré</p>
                            <a href="{{ route('organisateur.membres.create') }}" class="btn btn-primary mt-2">
                                <i class="fas fa-plus me-1"></i> Ajouter mon premier membre
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">
        {{ $membres->links() }}
    </div>
</div>
@endsection
