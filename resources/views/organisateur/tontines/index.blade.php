@extends('layouts.app')

@section('title', 'Mes tontines')
@section('page-title', 'Mes tontines')
@section('page-subtitle', 'Gestion de vos tontines')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Liste de mes tontines</span>
        <a href="{{ route('organisateur.tontines.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i> Nouvelle tontine
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Membres</th>
                        <th>Montant</th>
                        <th>Date début</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tontines as $index => $tontine)
                    <tr>
                        <td>{{ $tontines->firstItem() + $index }}</td>
                        <td><strong>{{ $tontine->nom }}</strong></td>
                        <td>
                            <span class="badge badge-primary">{{ $tontine->membres_count }}</span>
                        </td>
                        <td>{{ number_format($tontine->montant_base, 0, ',', ' ') }} FCFA</td>
                        <td>{{ \Carbon\Carbon::parse($tontine->date_debut)->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge badge-success">Active</span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('organisateur.tontines.show', $tontine) }}"
                                   class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('organisateur.tontines.edit', $tontine) }}"
                                   class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="{{ route('organisateur.tours.index', $tontine) }}"
                                   class="btn btn-sm btn-success">
                                    <i class="fas fa-calendar-alt"></i>
                                </a>
                                <form action="{{ route('organisateur.tontines.destroy', $tontine) }}"
                                      method="POST"
                                      onsubmit="return confirm('Supprimer cette tontine ?')">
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
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="fas fa-hand-holding-usd fa-2x d-block mb-2"></i>
                            Aucune tontine créée
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">
        {{ $tontines->links() }}
    </div>
</div>
@endsection
