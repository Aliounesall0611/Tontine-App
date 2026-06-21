@extends('layouts.app')

@section('title', 'Gestion des membres')
@section('page-title', 'Membres')
@section('page-subtitle', 'Liste de tous les membres de la plateforme')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Liste des membres</span>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.membres.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Nouveau membre
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Organisateur</th>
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
                        <td>{{ $membre->organisateur->user->name ?? 'N/A' }}</td>
                        <td>
                            <span class="badge badge-info">{{ $membre->tontines()->count() }}</span>
                        </td>
                        <td>{{ $membre->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.membres.show', $membre) }}"
                                   class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.membres.edit', $membre) }}"
                                   class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.membres.destroy', $membre) }}"
                                      method="POST"
                                      onsubmit="return confirm('Supprimer ce membre ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="fas fa-users fa-2x d-block mb-2"></i>
                            Aucun membre enregistré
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
