@extends('layouts.app')

@section('title', 'Fateh Jang Honda — Showroom Dashboard')
@section('page-title', 'Showroom Dashboard')
@section('page-subtitle', 'Fateh Jang Honda • Sales, Inventory & 3S Service Overview')

@push('styles')
    <style>
        .dashboard-compact .showroom-banner {
            padding: 0.75rem 1rem !important;
        }
        .dashboard-compact .showroom-banner h2 {
            font-size: 1rem !important;
        }
        .dashboard-compact .vip-card.p-3 {
            padding: 0.75rem !important;
        }
        .dashboard-compact .kpi-value {
            font-size: 1.15rem !important;
        }
        .dashboard-compact .kpi-icon {
            width: 34px;
            height: 34px;
            font-size: 0.95rem;
        }
        .dashboard-compact .table th,
        .dashboard-compact .table td {
            padding: 0.45rem 0.65rem;
            font-size: 0.76rem;
        }
        .dashboard-compact .list-group-item {
            padding-top: 0.4rem !important;
            padding-bottom: 0.4rem !important;
        }
    </style>
@endpush

@section('content')
<div class="dashboard-compact">
    <!-- Showroom Welcome Banner -->
    <div class="showroom-banner p-3 mb-2">
        <div class="row align-items-center g-2 position-relative" style="z-index: 1;">
            <div class="col-12 col-lg-8">
                <span class="badge bg-honda mb-1 px-2 py-1 rounded-pill" style="font-size: 0.66rem;">
                    <i class="bi bi-award me-1"></i> HONDA ATLAS 3S SHOWROOM
                </span>
                <h2 class="h5 fw-bold mb-1">Welcome to Fateh Jang Honda</h2>
                <p class="text-white-50 mb-0" style="font-size: 0.78rem;">
                    Monitor daily motorcycle sales, showroom stock, and 3S workshop deliveries in real time.
                </p>
            </div>
            <div class="col-12 col-lg-4 d-flex flex-wrap gap-2 justify-content-lg-end">
                <a href="{{ route('users.index') }}" class="btn btn-honda btn-sm px-3 py-1 rounded-2 fw-semibold flex-grow-1 flex-sm-grow-0">
                    <i class="bi bi-people me-1"></i> Staff &amp; Users
                </a>
            </div>
        </div>
    </div>

    <!-- KPI Stat Cards -->
    <div class="row g-2 mb-2">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="vip-card p-3 h-100">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <span class="text-muted fw-medium" style="font-size: 0.76rem;">Bikes Sold (Month)</span>
                        <div class="kpi-value h4 fw-bold mb-1 mt-1">48 Units</div>
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill" style="font-size: 0.68rem;">
                            <i class="bi bi-arrow-up-short"></i> +12.5% vs last mo
                        </span>
                    </div>
                    <div class="kpi-icon bg-honda-soft">
                        <i class="bi bi-bicycle"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="vip-card p-3 h-100">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <span class="text-muted fw-medium" style="font-size: 0.76rem;">Monthly Revenue</span>
                        <div class="kpi-value h4 fw-bold mb-1 mt-1">PKR 1.42 Cr</div>
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill" style="font-size: 0.68rem;">
                            <i class="bi bi-arrow-up-short"></i> +8.4% growth
                        </span>
                    </div>
                    <div class="kpi-icon bg-dark bg-opacity-10 text-dark">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="vip-card p-3 h-100">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <span class="text-muted fw-medium" style="font-size: 0.76rem;">Showroom Stock</span>
                        <div class="kpi-value h4 fw-bold mb-1 mt-1">64 Units</div>
                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill" style="font-size: 0.68rem;">
                            5 Active Models
                        </span>
                    </div>
                    <div class="kpi-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="vip-card p-3 h-100">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <span class="text-muted fw-medium" style="font-size: 0.76rem;">Service Bay Active</span>
                        <div class="kpi-value h4 fw-bold mb-1 mt-1">14 Bikes</div>
                        <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill" style="font-size: 0.68rem;">
                            4 Ready for Delivery
                        </span>
                    </div>
                    <div class="kpi-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-wrench-adjustable"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Analytics Graphs Row -->
    <div class="row g-2 mb-2">
        <div class="col-12 col-lg-8">
            <div class="vip-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div>
                        <h3 class="fw-bold mb-0" style="font-size: 0.9rem;">Monthly Sales &amp; Revenue Trend</h3>
                        <small class="text-muted" style="font-size: 0.72rem;">Last 6 months bike units sold vs monthly target</small>
                    </div>
                    <span class="badge bg-honda-soft rounded-pill px-2 py-1" style="font-size: 0.68rem;">2026</span>
                </div>
                <div style="position: relative; height: 185px;">
                    <canvas id="salesTrendChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="vip-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div>
                        <h3 class="fw-bold mb-0" style="font-size: 0.9rem;">Sales by Model</h3>
                        <small class="text-muted" style="font-size: 0.72rem;">Unit share this month</small>
                    </div>
                    <span class="badge bg-light text-dark border rounded-pill px-2 py-1" style="font-size: 0.68rem;">48 Units</span>
                </div>
                <div style="position: relative; height: 185px;">
                    <canvas id="modelShareChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Parts Buy & Sell Month-wise Graph + Showroom Stock by Model -->
    <div class="row g-2 mb-2">
        <div class="col-12 col-lg-8">
            <div class="vip-card p-3 h-100">
                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-2">
                    <div>
                        <h3 class="fw-bold mb-0" style="font-size: 0.9rem;">Spare Parts Buy &amp; Sell (Month-wise)</h3>
                        <small class="text-muted" style="font-size: 0.72rem;">Monthly parts purchased (Stock In) vs parts sold (Stock Out)</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-dark bg-opacity-10 text-dark rounded-pill px-2 py-1" style="font-size: 0.68rem;">Buy: 1,840 Qty</span>
                        <span class="badge bg-honda-soft rounded-pill px-2 py-1" style="font-size: 0.68rem;">Sell: 1,515 Qty</span>
                    </div>
                </div>
                <div style="position: relative; height: 190px;">
                    <canvas id="partsBuySellChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="vip-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div>
                        <h3 class="fw-bold mb-0" style="font-size: 0.9rem;">Showroom Stock by Model</h3>
                        <small class="text-muted" style="font-size: 0.72rem;">Live unit availability across popular Honda bikes</small>
                    </div>
                    <a href="#inventory" class="btn btn-outline-honda btn-sm rounded-2 py-1 px-2" style="font-size: 0.74rem;">View All</a>
                </div>

                <div class="d-flex flex-column gap-2 mt-2">
                    <div>
                        <div class="d-flex justify-content-between mb-1" style="font-size: 0.78rem;">
                            <span class="fw-semibold">Honda CD 70 (Red / Black)</span>
                            <span class="fw-bold text-dark">26 Units</span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-honda" role="progressbar" style="width: 82%"></div>
                        </div>
                    </div>

                    <div>
                        <div class="d-flex justify-content-between mb-1" style="font-size: 0.78rem;">
                            <span class="fw-semibold">Honda CG 125 (Classic)</span>
                            <span class="fw-bold text-dark">15 Units</span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-dark" role="progressbar" style="width: 58%"></div>
                        </div>
                    </div>

                    <div>
                        <div class="d-flex justify-content-between mb-1" style="font-size: 0.78rem;">
                            <span class="fw-semibold">Honda CG 125S Gold</span>
                            <span class="fw-bold text-dark">9 Units</span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-warning" role="progressbar" style="width: 40%"></div>
                        </div>
                    </div>

                    <div>
                        <div class="d-flex justify-content-between mb-1" style="font-size: 0.78rem;">
                            <span class="fw-semibold">Honda Pridor 100cc</span>
                            <span class="fw-bold text-dark">8 Units</span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: 34%"></div>
                        </div>
                    </div>

                    <div>
                        <div class="d-flex justify-content-between mb-1" style="font-size: 0.78rem;">
                            <span class="fw-semibold">Honda CB 150F</span>
                            <span class="fw-bold text-dark">6 Units</span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 26%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bike Sales vs Cash Collected & Low Stock Parts -->
    <div class="row g-2 mb-2">
        <div class="col-12 col-lg-7">
            <div class="vip-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div>
                        <h3 class="fw-bold mb-0" style="font-size: 0.9rem;">Bike Sales vs Cash Collected</h3>
                        <small class="text-muted" style="font-size: 0.72rem;">6-month PKR comparison from showroom ledger</small>
                    </div>
                </div>
                <div style="position: relative; height: 195px;">
                    <canvas id="bikeSalesVsCashChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="vip-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div>
                        <h3 class="fw-bold mb-0" style="font-size: 0.9rem;">Low Stock Parts</h3>
                        <small class="text-muted" style="font-size: 0.72rem;">Active parts with 5 or fewer units</small>
                    </div>
                    @can('inventory.create')
                        <a href="{{ route('inventory.create') }}" class="btn btn-outline-honda btn-sm rounded-2 py-1 px-2 fw-semibold" style="font-size: 0.74rem;">
                            Restock
                        </a>
                    @elsecan('inventory.view')
                        <a href="{{ route('inventory.index') }}" class="btn btn-outline-honda btn-sm rounded-2 py-1 px-2 fw-semibold" style="font-size: 0.74rem;">
                            Restock
                        </a>
                    @endcan
                </div>

                <div class="list-group list-group-flush">
                    @forelse ($lowStockParts as $part)
                        <div class="list-group-item px-0 py-2 d-flex align-items-center justify-content-between gap-2 {{ $loop->last ? 'border-bottom-0' : '' }}">
                            <div>
                                <div class="fw-semibold text-dark" style="font-size: 0.8rem;">{{ $part->name }}</div>
                                <small class="text-muted" style="font-size: 0.72rem;">
                                    {{ $part->part_number }} &bull; {{ $part->bikeModel?->name ?? 'General' }}
                                </small>
                            </div>
                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1 text-nowrap" style="font-size: 0.68rem;">
                                {{ $part->stock_qty }} left
                            </span>
                        </div>
                    @empty
                        <div class="text-center text-muted py-4" style="font-size: 0.8rem;">
                            All active parts have healthy stock levels.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Bookings & Sales & Customer Khata Balances -->
    <div class="row g-2 mb-2">
        <div class="col-12 col-lg-7">
            <div class="vip-card overflow-hidden h-100">
        <div class="p-2 px-3 border-bottom d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
            <div>
                <h3 class="fw-bold mb-0" style="font-size: 0.9rem;">Recent Bookings &amp; Sales</h3>
                <small class="text-muted" style="font-size: 0.72rem;">Latest motorcycle invoices from Fateh Jang Showroom</small>
            </div>
            <a href="#sales" class="btn btn-sm btn-light border rounded-2 align-self-start align-self-sm-auto" style="font-size: 0.74rem;">
                Export List <i class="bi bi-download ms-1"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-nowrap">
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Customer</th>
                        <th>Honda Model</th>
                        <th>Payment</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="fw-semibold text-dark">#FJH-1048</td>
                        <td>
                            <div class="fw-semibold">Hamza Tariq</div>
                            <small class="text-muted">0300-5512890</small>
                        </td>
                        <td>CG 125S Gold (Black)</td>
                        <td><span class="badge bg-light text-dark border">Cash</span></td>
                        <td class="fw-semibold">PKR 292,900</td>
                        <td><span class="badge bg-success bg-opacity-10 text-success rounded-pill">Delivered</span></td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-dark">#FJH-1047</td>
                        <td>
                            <div class="fw-semibold">Saadullah Khan</div>
                            <small class="text-muted">0333-9182734</small>
                        </td>
                        <td>CD 70 (Red)</td>
                        <td><span class="badge bg-light text-dark border">Installment</span></td>
                        <td class="fw-semibold">PKR 157,900</td>
                        <td><span class="badge bg-primary bg-opacity-10 text-primary rounded-pill">Booked</span></td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-dark">#FJH-1046</td>
                        <td>
                            <div class="fw-semibold">Zeeshan Malik</div>
                            <small class="text-muted">0312-4409821</small>
                        </td>
                        <td>CB 150F (Silver)</td>
                        <td><span class="badge bg-light text-dark border">Cash</span></td>
                        <td class="fw-semibold">PKR 493,900</td>
                        <td><span class="badge bg-success bg-opacity-10 text-success rounded-pill">Delivered</span></td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-dark">#FJH-1045</td>
                        <td>
                            <div class="fw-semibold">Adnan Qureshi</div>
                            <small class="text-muted">0345-8821094</small>
                        </td>
                        <td>Pridor 100cc (Blue)</td>
                        <td><span class="badge bg-light text-dark border">Installment</span></td>
                        <td class="fw-semibold">PKR 208,900</td>
                        <td><span class="badge bg-warning bg-opacity-10 text-warning rounded-pill">PDI Pending</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    </div>

        <div class="col-12 col-lg-5">
            <div class="vip-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div>
                        <h3 class="fw-bold mb-0" style="font-size: 0.9rem;">Customer Khata Balances</h3>
                    </div>
                    @can('customer-ledger.view')
                        <a href="{{ route('customer-ledger.index') }}" class="btn btn-sm btn-light border rounded-2 fw-semibold" style="font-size: 0.74rem;">
                            All Khata
                        </a>
                    @endcan
                </div>

                <div class="list-group list-group-flush">
                    @forelse ($customerKhataBalances as $khataCustomer)
                        @php
                            $netBalance = (float) $khataCustomer->net_balance;
                        @endphp
                        <a href="{{ route('customer-ledger.show', $khataCustomer) }}"
                           class="list-group-item list-group-item-action px-0 py-2 d-flex align-items-center justify-content-between gap-2 {{ $loop->last ? 'border-bottom-0' : '' }}">
                            <div>
                                <div class="fw-semibold text-dark" style="font-size: 0.8rem;">{{ $khataCustomer->name }}</div>
                                <small class="text-muted" style="font-size: 0.72rem;">{{ $khataCustomer->phone ?? '—' }}</small>
                            </div>
                            @if ($netBalance < 0)
                                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1 text-nowrap" style="font-size: 0.68rem;">
                                    Udhar: PKR {{ number_format(abs($netBalance), 0) }}
                                </span>
                            @else
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1 text-nowrap" style="font-size: 0.68rem;">
                                    Advance: PKR {{ number_format($netBalance, 0) }}
                                </span>
                            @endif
                        </a>
                    @empty
                        <div class="text-center text-muted py-4" style="font-size: 0.8rem;">
                            All customer khatas are settled.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
        (function () {
            const trendCtx = document.getElementById('salesTrendChart');
            if (trendCtx) {
                new Chart(trendCtx, {
                    type: 'bar',
                    data: {
                        labels: ['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                        datasets: [
                            {
                                label: 'Units Sold',
                                data: [32, 38, 35, 42, 44, 48],
                                backgroundColor: '#CC0000',
                                borderRadius: 6,
                                barPercentage: 0.55
                            },
                            {
                                label: 'Monthly Target',
                                data: [35, 35, 40, 40, 45, 45],
                                type: 'line',
                                borderColor: '#1E293B',
                                backgroundColor: 'rgba(30, 41, 59, 0.08)',
                                borderWidth: 2,
                                tension: 0.35,
                                pointRadius: 3
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: { boxWidth: 12, font: { size: 11 } }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: '#F1F5F9' },
                                ticks: { font: { size: 11 } }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { font: { size: 11 } }
                            }
                        }
                    }
                });
            }

            const shareCtx = document.getElementById('modelShareChart');
            if (shareCtx) {
                new Chart(shareCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['CD 70', 'CG 125', 'CG 125S Gold', 'Pridor', 'CB 150F'],
                        datasets: [{
                            data: [20, 13, 6, 5, 4],
                            backgroundColor: ['#CC0000', '#1E293B', '#F59E0B', '#2563EB', '#10B981'],
                            borderWidth: 2,
                            borderColor: '#FFFFFF'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '64%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { boxWidth: 10, padding: 12, font: { size: 11 } }
                            }
                        }
                    }
                });
            }

            const partsCtx = document.getElementById('partsBuySellChart');
            if (partsCtx) {
                new Chart(partsCtx, {
                    type: 'bar',
                    data: {
                        labels: ['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                        datasets: [
                            {
                                label: 'Parts Purchased (Buy)',
                                data: [260, 310, 290, 330, 310, 340],
                                backgroundColor: '#1E293B',
                                borderRadius: 6,
                                barPercentage: 0.65,
                                categoryPercentage: 0.55
                            },
                            {
                                label: 'Parts Sold (Sell)',
                                data: [215, 250, 240, 275, 260, 275],
                                backgroundColor: '#CC0000',
                                borderRadius: 6,
                                barPercentage: 0.65,
                                categoryPercentage: 0.55
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: { boxWidth: 12, font: { size: 11 } }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: '#F1F5F9' },
                                ticks: { font: { size: 11 } }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { font: { size: 11 } }
                            }
                        }
                    }
                });
            }

            const bikeSalesVsCashCtx = document.getElementById('bikeSalesVsCashChart');
            if (bikeSalesVsCashCtx) {
                new Chart(bikeSalesVsCashCtx, {
                    type: 'bar',
                    data: {
                        labels: @json($bikeSalesChartLabels),
                        datasets: [
                            {
                                label: 'Bike Sales (PKR)',
                                data: @json($bikeSalesChartBilled),
                                backgroundColor: '#CC0000',
                                borderRadius: 4,
                                barPercentage: 0.45,
                                categoryPercentage: 0.45
                            },
                            {
                                label: 'Cash Collected (PKR)',
                                data: @json($bikeSalesChartCollected),
                                backgroundColor: '#1E293B',
                                borderRadius: 4,
                                barPercentage: 0.45,
                                categoryPercentage: 0.45
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: { boxWidth: 10, font: { size: 11 } }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: '#F1F5F9' },
                                ticks: {
                                    font: { size: 11 },
                                    callback: function (value) {
                                        return Number(value).toLocaleString();
                                    }
                                }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { font: { size: 11 } }
                            }
                        }
                    }
                });
            }
        })();
    </script>
@endpush
