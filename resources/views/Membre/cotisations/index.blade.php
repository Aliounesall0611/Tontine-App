@extends('layouts.app')

@section('title', 'Mes cotisations')
@section('page-title', 'Mes cotisations')
@section('page-subtitle', 'Historique de mes paiements')

@section('content')
<!-- Stats -->
<div class="row g-4 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="stat-card success">
            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            <div class="stat-number">{{ $stats['total_paye'] ?? 0 }}</div>
            <div class="stat-label">Total payé (FCFA)</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card warning">
            <div class="stat-icon"><i class="fas fa-clock"></i></div>
            <div class="stat-number">{{ $stats['total_en_attente'] ?? 0 }}</div>
            <div class="stat-label">En attente (FCFA)</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card primary">
            <div class="stat-icon"><i class="fas fa-calendar-alt"></i></div>
            <div class="stat-number">{{ $stats['total_tours'] ?? 0 }}</div>
            <div class="stat-label">Total tours</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card info">
            <div class="stat-icon"><i class="fas fa-percent"></i></div>
            <div class="stat-number">{{ $stats['taux_succes'] ?? 0 }}%</div>
            <div class="stat-label">Taux de paiement</div>
        </div>
    </div>
</div>

<!-- Liste des cotisations -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-list me-2"></i> Historique des cotisations
    </div>
    <div class="card-body p-0">
        <div class="table-container">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tontine</th>
                        <th>Tour</th>
                        <th>Montant</th>
                        <th>Statut</th>
                        <th>Date paiement</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cotisations as $index => $cotisation)
                    <tr>
                        <td>{{ $cotisations->firstItem() + $index }}</td>
                        <td>{{ $cotisation->tour->tontine->nom ?? 'N/A' }}</td>
                        <td>#{{ $cotisation->tour->numero_tour ?? 'N/A' }}</td>
                        <td>{{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA</td>
                        <td>
                            @if($cotisation->est_paye)
                                <span class="badge bg-success">Payé</span>
                            @else
                                <span class="badge bg-warning">En attente</span>
                            @endif
                        </td>
                        <td>{{ $cotisation->date_paiement ? \Carbon\Carbon::parse($cotisation->date_paiement)->format('d/m/Y') : '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="fas fa-money-bill-wave fa-2x d-block mb-2"></i>
                            Aucune cotisation enregistrée
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">
        {{ $cotisations->links() }}
    </div>
</div>

<style>
.stat-card {
    border: none;
    border-radius: 12px;
    color: #fff;
    padding: 0;
    overflow: hidden;
    transition: transform 0.3s, box-shadow 0.3s;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.stat-card.success { background: linear-gradient(135deg, #27ae60, #2ecc71); }
.stat-card.warning { background: linear-gradient(135deg, #f39c12, #f1c40f); }
.stat-card.primary { background: linear-gradient(135deg, #2c3e50, #3498db); }
.stat-card.info { background: linear-gradient(135deg, #2980b9, #3498db); }

.stat-card .card-body {
    padding: 20px 24px;
    position: relative;
}

.stat-card .stat-icon {
    position: absolute;
    right: 15px;
    top: 15px;
    font-size: 28px;
    opacity: 0.3;
}

.stat-card .stat-number {
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 4px;
}

.stat-card .stat-label {
    font-size: 14px;
    opacity: 0.9;
    font-weight: 300;
}

.table-container {
    overflow-x: auto;
}

.table {
    margin-bottom: 0;
}

.table thead th {
    background: #f8f9fa;
    border-bottom: 2px solid #e9ecef;
    font-weight: 600;
    color: #2c3e50;
    padding: 12px 16px;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.table tbody td {
    padding: 12px 16px;
    vertical-align: middle;
    border-bottom: 1px solid #f1f3f5;
}

.table tbody tr:hover {
    background: #f8f9fa;
}

.card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    margin-bottom: 24px;
}

.card-header {
    background: transparent;
    border-bottom: 1px solid #e9ecef;
    padding: 16px 24px;
    font-weight: 600;
}

.card-footer {
    background: transparent;
    border-top: 1px solid #e9ecef;
    padding: 12px 24px;
}

.badge {
    padding: 5px 12px;
    font-weight: 500;
    border-radius: 20px;
}
</style>
@endsection
