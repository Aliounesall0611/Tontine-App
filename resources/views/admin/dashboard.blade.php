@extends('layouts.app')

@section('title', 'Tableau de bord - Admin')
@section('page-title', 'Tableau de bord')
@section('page-subtitle', 'Vue d\'ensemble de la plateforme')

@section('content')
<!-- Stats Cards avec animations -->
<div class="row g-4">
    <div class="col-md-3 col-sm-6">
        <div class="stat-card primary animate-on-scroll">
            <div class="card-body">
                <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
                <div class="stat-number" data-count="{{ $stats['total_cotisations'] ?? 0 }}">
                    {{ number_format($stats['total_cotisations'] ?? 0, 0, ',', ' ') }}
                </div>
                <div class="stat-label">Total cotisations (FCFA)</div>
                <div class="stat-progress">
                    <div class="progress-bar" style="width: 75%"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card success animate-on-scroll">
            <div class="card-body">
                <div class="stat-icon"><i class="fas fa-user-tie"></i></div>
                <div class="stat-number" data-count="{{ $stats['total_organisateurs'] ?? 0 }}">
                    {{ $stats['total_organisateurs'] ?? 0 }}
                </div>
                <div class="stat-label">Organisateurs</div>
                <div class="stat-progress">
                    <div class="progress-bar" style="width: 60%"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card info animate-on-scroll">
            <div class="card-body">
                <div class="stat-icon"><i class="fas fa-user-friends"></i></div>
                <div class="stat-number" data-count="{{ $stats['total_membres'] ?? 0 }}">
                    {{ $stats['total_membres'] ?? 0 }}
                </div>
                <div class="stat-label">Membres</div>
                <div class="stat-progress">
                    <div class="progress-bar" style="width: 85%"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card warning animate-on-scroll">
            <div class="card-body">
                <div class="stat-icon"><i class="fas fa-hand-holding-usd"></i></div>
                <div class="stat-number" data-count="{{ $stats['total_tontines'] ?? 0 }}">
                    {{ $stats['total_tontines'] ?? 0 }}
                </div>
                <div class="stat-label">Tontines</div>
                <div class="stat-progress">
                    <div class="progress-bar" style="width: 45%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Graphique et Statistiques supplémentaires -->
<div class="row g-4 mt-3">
    <div class="col-md-8">
        <div class="card card-hover">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-chart-line me-2 text-primary"></i> Évolution des cotisations</span>
                <span class="badge bg-primary">7 jours</span>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="dashboardChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-hover">
            <div class="card-header">
                <i class="fas fa-info-circle me-2 text-info"></i> Statistiques rapides
            </div>
            <div class="card-body">
                <div class="quick-stats">
                    <div class="quick-stat-item">
                        <div class="quick-stat-icon bg-primary-light">
                            <i class="fas fa-calendar-check text-primary"></i>
                        </div>
                        <div class="quick-stat-info">
                            <span class="quick-stat-value">{{ $stats['total_tontines'] ?? 0 }}</span>
                            <span class="quick-stat-label">Tontines actives</span>
                        </div>
                    </div>
                    <div class="quick-stat-item">
                        <div class="quick-stat-icon bg-success-light">
                            <i class="fas fa-check-circle text-success"></i>
                        </div>
                        <div class="quick-stat-info">
                            <span class="quick-stat-value">78%</span>
                            <span class="quick-stat-label">Taux de participation</span>
                        </div>
                    </div>
                    <div class="quick-stat-item">
                        <div class="quick-stat-icon bg-warning-light">
                            <i class="fas fa-clock text-warning"></i>
                        </div>
                        <div class="quick-stat-info">
                            <span class="quick-stat-value">12</span>
                            <span class="quick-stat-label">Tours en attente</span>
                        </div>
                    </div>
                    <div class="quick-stat-item">
                        <div class="quick-stat-icon bg-danger-light">
                            <i class="fas fa-exclamation-triangle text-danger"></i>
                        </div>
                        <div class="quick-stat-info">
                            <span class="quick-stat-value">3</span>
                            <span class="quick-stat-label">Cotisations impayées</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Dernières tontines et organisateurs -->
<div class="row g-4 mt-2">
    <div class="col-md-6">
        <div class="card card-hover">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-hand-holding-usd me-2 text-success"></i> Dernières tontines</span>
                <a href="{{ route('admin.tontines.index') }}" class="btn btn-sm btn-outline-primary">
                    Voir tout <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-container">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Organisateur</th>
                                <th>Montant</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(($stats['recent_tontines'] ?? []) as $tontine)
                            <tr class="table-row-animate">
                                <td><strong>{{ $tontine->nom }}</strong></td>
                                <td>
                                    <span class="badge bg-info-light">{{ $tontine->organisateur->user->name ?? 'N/A' }}</span>
                                </td>
                                <td>{{ number_format($tontine->montant_base, 0, ',', ' ') }} FCFA</td>
                                <td>{{ \Carbon\Carbon::parse($tontine->date_debut)->format('d/m/Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                                    Aucune tontine enregistrée
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-hover">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-users-cog me-2 text-info"></i> Derniers organisateurs</span>
                <a href="{{ route('admin.organisateurs.index') }}" class="btn btn-sm btn-outline-primary">
                    Voir tout <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-container">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Téléphone</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(($stats['recent_organisateurs'] ?? []) as $org)
                            <tr class="table-row-animate">
                                <td><strong>{{ $org->prenom }} {{ $org->nom }}</strong></td>
                                <td>{{ $org->user->email ?? 'N/A' }}</td>
                                <td>{{ $org->telephone }}</td>
                                <td>{{ $org->created_at->format('d/m/Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                                    Aucun organisateur enregistré
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Styles et animations -->
<style>
/* === STAT CARDS === */
.stat-card {
    border: none;
    border-radius: 16px;
    color: #fff;
    padding: 0;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    position: relative;
    cursor: pointer;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    transform: scale(0);
    transition: transform 0.6s ease;
}

.stat-card:hover::before {
    transform: scale(1);
}

.stat-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 16px 40px rgba(0,0,0,0.2);
}

.stat-card .card-body {
    padding: 24px 28px;
    position: relative;
    z-index: 1;
}

.stat-card .stat-icon {
    position: absolute;
    right: 20px;
    top: 20px;
    font-size: 32px;
    opacity: 0.25;
    transition: all 0.4s ease;
}

.stat-card:hover .stat-icon {
    opacity: 0.5;
    transform: scale(1.2) rotate(-5deg);
}

.stat-card .stat-number {
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 4px;
    letter-spacing: 0.5px;
}

.stat-card .stat-label {
    font-size: 14px;
    opacity: 0.85;
    font-weight: 300;
    letter-spacing: 0.3px;
}

.stat-card .stat-progress {
    height: 4px;
    background: rgba(255,255,255,0.2);
    border-radius: 4px;
    margin-top: 14px;
    overflow: hidden;
}

.stat-card .stat-progress .progress-bar {
    height: 100%;
    background: rgba(255,255,255,0.6);
    border-radius: 4px;
    transition: width 1.5s ease;
    width: 0%;
}

.stat-card.primary {
    background: linear-gradient(135deg, #1a252f 0%, #2c3e50 50%, #3498db 100%);
}
.stat-card.success {
    background: linear-gradient(135deg, #1a5e2e 0%, #27ae60 50%, #2ecc71 100%);
}
.stat-card.info {
    background: linear-gradient(135deg, #1a5276 0%, #2980b9 50%, #3498db 100%);
}
.stat-card.warning {
    background: linear-gradient(135deg, #7d5a0a 0%, #f39c12 50%, #f1c40f 100%);
}

/* === ANIMATIONS === */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-on-scroll {
    animation: fadeInUp 0.8s ease forwards;
    opacity: 0;
}

.animate-on-scroll:nth-child(1) { animation-delay: 0.1s; }
.animate-on-scroll:nth-child(2) { animation-delay: 0.3s; }
.animate-on-scroll:nth-child(3) { animation-delay: 0.5s; }
.animate-on-scroll:nth-child(4) { animation-delay: 0.7s; }

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(-20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.table-row-animate {
    animation: slideIn 0.5s ease forwards;
    opacity: 0;
}

.table-row-animate:nth-child(1) { animation-delay: 0.1s; }
.table-row-animate:nth-child(2) { animation-delay: 0.2s; }
.table-row-animate:nth-child(3) { animation-delay: 0.3s; }
.table-row-animate:nth-child(4) { animation-delay: 0.4s; }
.table-row-animate:nth-child(5) { animation-delay: 0.5s; }

/* === CARDS === */
.card {
    border: none;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.06);
    margin-bottom: 24px;
    transition: all 0.3s ease;
    overflow: hidden;
}

.card-hover:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.12);
}

.card-header {
    background: transparent;
    border-bottom: 1px solid #f0f0f0;
    padding: 18px 24px;
    font-weight: 600;
    color: #2c3e50;
}

.card-body {
    padding: 20px 24px;
}

/* === TABLES === */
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
    padding: 14px 16px;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.table tbody td {
    padding: 14px 16px;
    vertical-align: middle;
    border-bottom: 1px solid #f5f5f5;
    font-size: 14px;
}

.table tbody tr:hover {
    background: #f8f9fa;
}

/* === BADGES === */
.badge {
    padding: 6px 14px;
    font-weight: 500;
    border-radius: 20px;
    font-size: 12px;
}

.badge-info-light {
    background: #e3f2fd;
    color: #0d47a1;
}

/* === QUICK STATS === */
.quick-stats {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.quick-stat-item {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 12px 16px;
    background: #f8f9fa;
    border-radius: 12px;
    transition: all 0.3s ease;
}

.quick-stat-item:hover {
    background: #e9ecef;
    transform: translateX(4px);
}

.quick-stat-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}

.bg-primary-light { background: #e3f2fd; }
.bg-success-light { background: #e8f5e9; }
.bg-warning-light { background: #fff3e0; }
.bg-danger-light { background: #fbe9e7; }

.quick-stat-info {
    flex: 1;
}

.quick-stat-value {
    display: block;
    font-size: 18px;
    font-weight: 700;
    color: #2c3e50;
}

.quick-stat-label {
    display: block;
    font-size: 13px;
    color: #6c757d;
}

/* === CHART === */
.chart-container {
    position: relative;
    height: 250px;
}

/* === RESPONSIVE === */
@media (max-width: 768px) {
    .stat-card .stat-number {
        font-size: 24px;
    }
    .stat-card .stat-icon {
        font-size: 24px;
        right: 14px;
        top: 14px;
    }
    .stat-card .card-body {
        padding: 18px 20px;
    }
    .quick-stat-item {
        padding: 10px 14px;
    }
    .quick-stat-value {
        font-size: 16px;
    }
}

@media (max-width: 576px) {
    .stat-card .stat-number {
        font-size: 20px;
    }
    .stat-card .stat-icon {
        font-size: 20px;
        right: 10px;
        top: 10px;
    }
}
</style>
@endsection

@push('scripts')
<!-- Chart.js pour le graphique -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animation des nombres
        document.querySelectorAll('.stat-number').forEach(el => {
            const target = parseInt(el.getAttribute('data-count')) || 0;
            let current = 0;
            const increment = Math.ceil(target / 60);
            const duration = 1500;
            const step = duration / 60;

            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                // Ne mettre à jour que si le nombre est un entier
                if (Number.isInteger(target)) {
                    el.textContent = current.toLocaleString('fr-FR');
                }
            }, step);
        });

        // Graphique
        const ctx = document.getElementById('dashboardChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'],
                datasets: [{
                    label: 'Cotisations (FCFA)',
                    data: [12500, 15000, 18000, 22000, 19000, 28000, 32000],
                    borderColor: '#3498db',
                    backgroundColor: 'rgba(52, 152, 219, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#3498db',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString('fr-FR') + ' FCFA';
                            }
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                }
            }
        });
    });
</script>
@endpush
