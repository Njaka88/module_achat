@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold text-dark mb-1">Tableau de Bord</h2>
        <p class="text-muted small">Aperçu général de votre activité et état du stock</p>
    </div>
</div>

<div class="row">
    <!-- Valeur Stock -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100 border-0 shadow-sm overflow-hidden">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-primary bg-opacity-10 p-3 rounded-3">
                        <i class="bi bi-currency-dollar fs-4 text-primary"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted small text-uppercase fw-bold mb-1">Valeur Stock</h6>
                        <h4 class="mb-0 fw-bold">{{ number_format($valeurStock, 0, ',', ' ') }} Ar</h4>
                    </div>
                </div>
            </div>
            <div class="progress rounded-0" style="height: 4px;">
                <div class="progress-bar bg-primary" role="progressbar" style="width: 100%"></div>
            </div>
        </div>
    </div>

    <!-- Produits en Rupture -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100 border-0 shadow-sm overflow-hidden">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-danger bg-opacity-10 p-3 rounded-3">
                        <i class="bi bi-exclamation-triangle fs-4 text-danger"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted small text-uppercase fw-bold mb-1">Ruptures</h6>
                        <h4 class="mb-0 fw-bold text-danger">{{ $produitsEnRupture }}</h4>
                    </div>
                </div>
            </div>
            <div class="progress rounded-0" style="height: 4px;">
                <div class="progress-bar bg-danger" role="progressbar" style="width: {{ $produitsEnRupture > 0 ? '100%' : '0%' }}"></div>
            </div>
        </div>
    </div>

    <!-- DA en attente -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100 border-0 shadow-sm overflow-hidden">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-warning bg-opacity-10 p-3 rounded-3">
                        <i class="bi bi-file-earmark-text fs-4 text-warning"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted small text-uppercase fw-bold mb-1">DA en attente</h6>
                        <h4 class="mb-0 fw-bold">{{ $daEnAttente }}</h4>
                    </div>
                </div>
            </div>
            <div class="progress rounded-0" style="height: 4px;">
                <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $daEnAttente > 0 ? '100%' : '0%' }}"></div>
            </div>
        </div>
    </div>

    <!-- BC en attente -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100 border-0 shadow-sm overflow-hidden">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-info bg-opacity-10 p-3 rounded-3">
                        <i class="bi bi-cart-check fs-4 text-info"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted small text-uppercase fw-bold mb-1">BC en attente</h6>
                        <h4 class="mb-0 fw-bold">{{ $bcEnAttente }}</h4>
                    </div>
                </div>
            </div>
            <div class="progress rounded-0" style="height: 4px;">
                <div class="progress-bar bg-info" role="progressbar" style="width: {{ $bcEnAttente > 0 ? '100%' : '0%' }}"></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Profit Total -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-success bg-opacity-10 p-3 rounded-3">
                        <i class="bi bi-graph-up-arrow fs-4 text-success"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted small text-uppercase fw-bold mb-1">Profit Total (7j)</h6>
                        <h4 class="mb-0 fw-bold text-success">{{ number_format($profitTotal, 0, ',', ' ') }} Ar</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CA Total -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-primary bg-opacity-10 p-3 rounded-3" style="background-color: rgba(102, 16, 242, 0.1) !important;">
                        <i class="bi bi-cash-stack fs-4" style="color: #6610f2;"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted small text-uppercase fw-bold mb-1">CA Total (7j)</h6>
                        <h4 class="mb-0 fw-bold" style="color: #6610f2;">{{ number_format($caTotal, 0, ',', ' ') }} Ar</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Taux Marge Moyen -->
    <div class="col-xl-4 col-md-12 mb-4">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-dark bg-opacity-10 p-3 rounded-3">
                        <i class="bi bi-percent fs-4 text-dark"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted small text-uppercase fw-bold mb-1">Marge Moyenne</h6>
                        <h4 class="mb-0 fw-bold">{{ number_format($tauxMargeMoyen, 1) }} %</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Graphique de Performance -->
    <div class="col-lg-8 mb-4">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Performance des 7 derniers jours</h5>
                <div class="dropdown">
                    <button class="btn btn-sm btn-light border" type="button">
                        <i class="bi bi-calendar3 me-1"></i> 7 Jours
                    </button>
                </div>
            </div>
            <div class="card-body px-4 pb-4">
                <div style="height: 350px;">
                    <canvas id="performanceChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Produits Rentables -->
    <div class="col-lg-4 mb-4">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Top 5 Produits Rentables</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light bg-opacity-50">
                            <tr>
                                <th class="ps-4 border-0 small text-uppercase text-muted">Produit</th>
                                <th class="text-end pe-4 border-0 small text-uppercase text-muted">Profit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topProduitsRentables as $produit)
                            <tr>
                                <td class="ps-4 py-3 border-0">
                                    <div class="fw-bold text-dark">{{ $produit->nom }}</div>
                                    <div class="text-muted small">{{ number_format($produit->qte_vendue, 0) }} unités vendues</div>
                                </td>
                                <td class="text-end pe-4 py-3 border-0">
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fw-bold">
                                        {{ number_format($produit->profit_total, 0, ',', ' ') }} Ar
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white border-0 text-center py-3">
                <a href="#" class="text-primary text-decoration-none small fw-bold">Voir tous les rapports <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Stock par Dépôt -->
    <div class="col-md-6 mb-4">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Répartition du Stock par Dépôt</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light bg-opacity-50">
                            <tr>
                                <th class="border-0 small text-uppercase text-muted">Dépôt</th>
                                <th class="text-end border-0 small text-uppercase text-muted">Quantité Totale</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stockParDepot as $item)
                            <tr>
                                <td class="py-3 border-0 fw-medium">{{ $item->depot->nom }}</td>
                                <td class="text-end py-3 border-0 fw-bold text-primary">{{ number_format($item->total_quantite, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Alertes Péremption -->
    <div class="col-md-6 mb-4">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Alertes Péremption</h5>
                <span class="badge bg-danger rounded-pill">{{ count($alertesPeremption) }} alertes</span>
            </div>
            <div class="card-body">
                @if(count($alertesPeremption) > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light bg-opacity-50">
                            <tr>
                                <th class="border-0 small text-uppercase text-muted">Produit / Lot</th>
                                <th class="border-0 small text-uppercase text-muted">Dépôt</th>
                                <th class="text-end border-0 small text-uppercase text-muted">Date DLUO</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($alertesPeremption as $alerte)
                            <tr>
                                <td class="py-3 border-0">
                                    <div class="fw-bold text-dark">{{ $alerte->produit->nom }}</div>
                                    <div class="text-muted small">Lot: {{ $alerte->numero_lot }}</div>
                                </td>
                                <td class="py-3 border-0">{{ $alerte->depot->nom }}</td>
                                <td class="text-end py-3 border-0">
                                    <span class="text-danger fw-bold">
                                        {{ \Carbon\Carbon::parse($alerte->date_peremption)->format('d/m/Y') }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-5">
                    <i class="bi bi-check-circle text-success display-4 mb-3"></i>
                    <p class="text-muted">Aucune alerte de péremption à venir</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('performanceChart').getContext('2d');
        const chartData = @json($chartData);
        
        const labels = chartData.map(item => {
            const date = new Date(item.date);
            return date.toLocaleDateString('fr-FR', { day: '2-digit', month: 'short' });
        });
        const caData = chartData.map(item => item.ca);
        const profitData = chartData.map(item => item.profit);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Chiffre d\'Affaires',
                        data: caData,
                        borderColor: '#6610f2',
                        backgroundColor: 'rgba(102, 16, 242, 0.1)',
                        borderWidth: 3,
                        tension: 0.3,
                        fill: true
                    },
                    {
                        label: 'Profit (Marge)',
                        data: profitData,
                        borderColor: '#198754',
                        backgroundColor: 'rgba(25, 135, 84, 0.1)',
                        borderWidth: 3,
                        tension: 0.3,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    label += new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'MGA' }).format(context.parsed.y).replace('MGA', 'Ar');
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString('fr-FR') + ' Ar';
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endsection
