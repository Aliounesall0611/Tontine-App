@extends('layouts.app')

@section('title', 'Tableau de bord - Membre')
@section('page-title', 'Tableau de bord')
@section('page-subtitle', 'Vue d\'ensemble de votre espace membre')

@section('content')
@if(isset($message))
    <div class="alert alert-info">
        <i class="fas fa-info-circle me-2"></i> {{ $message }}
    </div>
@else
<div class="row g-4">
    <!-- Stats Cards -->
    <div class="col-md-4 col-sm-6">
        <div class="stat-card primary">
            <div class="stat-icon"><i class="fas fa-hand-holding-usd"></i></div>
            <div class="stat-number">{{ $tontines->count() }}</div>
            <div class="stat-label">Mes tontines</div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6">
        <div class="stat-card success">
            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            <div class="stat-number">{{ $cotisations->where('est_paye', 1)->count() }}</div>
            <div class="stat-label">Cotisations payées</div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6">
        <div class="stat-card warning">
            <div class="stat-icon"><i class="fas fa-clock"></i></div>
            <div class="stat-number">{{ $cotisations->where('est_paye', 0)->count() }}</div>
            <div class="stat-label">Cotisations en attente</div>
        </div>
    </div>
</div>

<div class="row g-4 mt-2">
    <!-- Mes tontines -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-hand-holding-usd me-2"></i> Mes tontines
            </div>
            <div class="card-body p-0">
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Montant</th>
                                <th>Date début</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tontines as $tontine)
                            <tr>
                                <td>{{ $tontine->nom }}</td>
                                <td>{{ number_format($tontine->montant_base, 0, ',', ' ') }} FCFA</td>
                                <td>{{ \Carbon\Carbon::parse($tontine->date_debut)->format('d/m/Y') }}</td>
                                <td>
                                    <a href="{{ route('membre.tontine.show') }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">
                                    Aucune tontine
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Graphique des cotisations -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-chart-bar me-2"></i> Évolution des cotisations</span>
                <span class="badge bg-primary">{{ $cotisations->count() }} cotisations</span>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="cotisationsChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bénéficiaires des prochains tours -->
@if($tontines->count() > 0)
<div class="row g-4 mt-2">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-info text-white">
                <i class="fas fa-trophy me-2"></i> Bénéficiaires des prochains tours
            </div>
            <div class="card-body p-0">
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Tontine</th>
                                <th>Tour</th>
                                <th>Date</th>
                                <th>Bénéficiaire</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tontines as $tontine)
                                @php
                                    $prochainsTours = $tontine->tours()
                                        ->where('date', '>=', now())
                                        ->orderBy('date', 'asc')
                                        ->take(3)
                                        ->get();
                                @endphp
                                @forelse($prochainsTours as $tour)
                                <tr>
                                    <td><strong>{{ $tontine->nom }}</strong></td>
                                    <td><span class="badge bg-secondary">#{{ $tour->numero_tour }}</span></td>
                                    <td>{{ \Carbon\Carbon::parse($tour->date)->format('d/m/Y') }}</td>
                                    <td>
                                        @if($tour->beneficiaire)
                                            <span class="badge bg-primary">{{ $tour->beneficiaire->prenom }} {{ $tour->beneficiaire->nom }}</span>
                                        @else
                                            <span class="text-muted">Non défini</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($tour->statut == 'ouvert')
                                            <span class="badge bg-success">Ouvert</span>
                                        @else
                                            <span class="badge bg-secondary">Fermé</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">
                                        Aucun tour à venir pour cette tontine
                                    </td>
                                </tr>
                                @endforelse
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endif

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

.stat-card.primary { background: linear-gradient(135deg, #2c3e50, #3498db); }
.stat-card.success { background: linear-gradient(135deg, #27ae60, #2ecc71); }
.stat-card.warning { background: linear-gradient(135deg, #f39c12, #f1c40f); }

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

.badge {
    padding: 5px 12px;
    font-weight: 500;
    border-radius: 20px;
}

.btn-sm {
    padding: 4px 12px;
    font-size: 13px;
    border-radius: 8px;
}

/* Styles pour le graphique */
.chart-container {
    position: relative;
    height: 250px;
    width: 100%;
}
</style>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Préparer les données pour le graphique
        @php
            $cotisationsData = $cotisations->reverse()->take(10)->values();
            $labels = [];
            $payes = [];
            $enAttente = [];

            foreach ($cotisationsData as $cotisation) {
                $labels[] = '#' . ($cotisation->tour->numero_tour ?? 'N/A');
                $payes[] = $cotisation->est_paye ? 1 : 0;
                $enAttente[] = $cotisation->est_paye ? 0 : 1;
            }
        @endphp

        const ctx = document.getElementById('cotisationsChart').getContext('2d');

        // Données pour le graphique
        const chartData = {
            labels: {!! json_encode($labels) !!},
            datasets: [
                {
                    label: 'Payé',
                    data: {!! json_encode($payes) !!},
                    backgroundColor: 'rgba(46, 204, 113, 0.8)',
                    borderColor: '#27ae60',
                    borderWidth: 2,
                    borderRadius: 4,
                },
                {
                    label: 'En attente',
                    data: {!! json_encode($enAttente) !!},
                    backgroundColor: 'rgba(241, 196, 15, 0.8)',
                    borderColor: '#f39c12',
                    borderWidth: 2,
                    borderRadius: 4,
                }
            ]
        };

        // Configurer le graphique
        new Chart(ctx, {
            type: 'bar',
            data: chartData,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: {
                                size: 12,
                                weight: '500'
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                let value = context.raw;
                                if (value === 1) {
                                    return label + ': ✅ Payé';
                                } else if (value === 0) {
                                    return label + ': ⏳ En attente';
                                }
                                return label + ': ' + value;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                size: 11
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        max: 1.5,
                        ticks: {
                            stepSize: 1,
                            callback: function(value) {
                                if (value === 0) return 'En attente';
                                if (value === 1) return 'Payé';
                                return '';
                            },
                            font: {
                                size: 11
                            }
                        },
                        grid: {
                            color: 'rgba(0,0,0,0.05)'
                        }
                    }
                },
                // Animation
                animation: {
                    duration: 1500,
                    easing: 'easeInOutQuart'
                }
            }
        });
    });
</script>
@endpush
@endsection
