@extends('layouts.app')

@section('title', 'Gestion des tontines')
@section('page-title', 'Tontines')
@section('page-subtitle', 'Liste de toutes les tontines de la plateforme')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-list me-2"></i> Liste des tontines</span>
        <div>
            <span class="badge bg-primary">{{ $tontines->total() ?? 0 }} tontines</span>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Organisateur</th>
                        <th>Montant</th>
                        <th>Membres</th>
                        <th>Date début</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tontines as $index => $tontine)
                    <tr>
                        <td>{{ $tontines->firstItem() + $index }}</td>
                        <td><strong>{{ $tontine->nom }}</strong></td>
                        <td>
                            @if($tontine->organisateur && $tontine->organisateur->user)
                                <span class="badge bg-info">{{ $tontine->organisateur->user->name }}</span>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <td>{{ number_format($tontine->montant_base, 0, ',', ' ') }} FCFA</td>
                        <td>
                            <span class="badge bg-success">{{ $tontine->membres->count() }}</span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($tontine->date_debut)->format('d/m/Y') }}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.tontines.show', $tontine) }}"
                                   class="btn btn-info" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if(auth()->user()->isOrganisateur() && auth()->user()->organisateur->id == $tontine->organisateur_id)
                                <a href="{{ route('organisateur.tontines.edit', $tontine) }}"
                                   class="btn btn-warning" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="{{ route('organisateur.tours.index', $tontine) }}"
                                   class="btn btn-secondary" title="Gérer les tours">
                                    <i class="fas fa-calendar-alt"></i>
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            <i class="fas fa-hand-holding-usd fa-3x d-block mb-3"></i>
                            <p class="fs-5">Aucune tontine enregistrée</p>
                            <p class="small">Les tontines créées par les organisateurs apparaîtront ici.</p>
                            @if(auth()->user()->isOrganisateur())
                            <a href="{{ route('organisateur.tontines.create') }}" class="btn btn-primary mt-3">
                                <i class="fas fa-plus me-1"></i> Créer ma première tontine
                            </a>
                            @endif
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
