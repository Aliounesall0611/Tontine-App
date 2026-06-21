@extends('layouts.app')

@section('title', 'Gestion des tontines')
@section('page-title', 'Tontines')
@section('page-subtitle', 'Liste de toutes les tontines de la plateforme')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Liste des tontines</span>
    </div>
    <div class="card-body p-0">
        <div class="table-container">
            <table class="table">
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
                                {{ $tontine->organisateur->user->name }}
                            @else
                                N/A
                            @endif
                        </td>
                        <td>{{ number_format($tontine->montant_base, 0, ',', ' ') }} FCFA</td>
                        <td>
                            <span class="badge badge-info">{{ $tontine->membres()->count() }}</span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($tontine->date_debut)->format('d/m/Y') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.tontines.show', $tontine) }}"
                                   class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="fas fa-hand-holding-usd fa-2x d-block mb-2"></i>
                            Aucune tontine enregistrée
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
