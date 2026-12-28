@extends('layouts.app')

@section('title', 'Fateh Jang Honda — Showroom Dashboard')
@section('page-title', 'Showroom Dashboard')
@section('page-subtitle', 'Fateh Jang Honda • Sales, Inventory & 3S Service Overview')

@section('content')
    <!-- Showroom Welcome Banner -->
    <div class="showroom-banner p-3 mb-3">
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
                <a href="{{ route('roles.index') }}" class="btn btn-honda btn-sm px-3 py-1 rounded-2 fw-semibold flex-grow-1 flex-sm-grow-0">
                    <i class="bi bi-person-badge me-1"></i> Roles
                </a>
                <a href="#service" class="btn btn-outline-light btn-sm px-3 py-1 rounded-2 fw-semibold flex-grow-1 flex-sm-grow-0">
                    <i class="bi bi-tools me-1"></i> Book Service
                </a>
            </div>
        </div>
    </div>

    <!-- KPI Stat Cards -->
    <div class="row g-2 g-md-3 mb-3">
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

    <!-- Middle Row: Model Stock + Today's Service Queue -->
    <div class="row g-2 g-md-3 mb-3">
        <div class="col-12 col-lg-7">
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

        <div class="col-12 col-lg-5">
            <div class="vip-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div>
                        <h3 class="fw-bold mb-0" style="font-size: 0.9rem;">Today's Service &amp; Delivery</h3>
                        <small class="text-muted" style="font-size: 0.72rem;">Workshop bays &amp; customer pickups</small>
                    </div>
                    <span class="badge bg-honda-soft rounded-pill px-2 py-1" style="font-size: 0.68rem;">Live</span>
                </div>

                <div class="list-group list-group-flush">
                    <div class="list-group-item px-0 py-2 d-flex align-items-center justify-content-between gap-2">
                        <div>
                            <div class="fw-semibold" style="font-size: 0.8rem;">CG 125 — Full Tuning &amp; Oil</div>
                            <small class="text-muted" style="font-size: 0.72rem;">Bay #1 &bull; Tariq Mehmood</small>
                        </div>
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill" style="font-size: 0.68rem;">Ready</span>
                    </div>

                    <div class="list-group-item px-0 py-2 d-flex align-items-center justify-content-between gap-2">
                        <div>
                            <div class="fw-semibold" style="font-size: 0.8rem;">CD 70 — 1st Free Service</div>
                            <small class="text-muted" style="font-size: 0.72rem;">Bay #2 &bull; Bilal Ahmed</small>
                        </div>
                        <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill" style="font-size: 0.68rem;">In Progress</span>
                    </div>

                    <div class="list-group-item px-0 py-2 d-flex align-items-center justify-content-between gap-2">
                        <div>
                            <div class="fw-semibold" style="font-size: 0.8rem;">CB 150F — New Delivery PDI</div>
                            <small class="text-muted" style="font-size: 0.72rem;">Showroom &bull; Usman Khan</small>
                        </div>
                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill" style="font-size: 0.68rem;">Scheduled</span>
                    </div>

                    <div class="list-group-item px-0 py-2 d-flex align-items-center justify-content-between gap-2 border-bottom-0">
                        <div>
                            <div class="fw-semibold" style="font-size: 0.8rem;">Pridor — Brake &amp; Chain Kit</div>
                            <small class="text-muted" style="font-size: 0.72rem;">Bay #4 &bull; Kamran Ali</small>
                        </div>
                        <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill" style="font-size: 0.68rem;">Waiting</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Showroom Sales Table -->
    <div class="vip-card overflow-hidden">
        <div class="p-3 border-bottom d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
            <div>
                <h3 class="fw-bold mb-0" style="font-size: 0.9rem;">Recent Bookings &amp; Sales</h3>
                <small class="text-muted" style="font-size: 0.72rem;">Latest motorcycle invoices from Fateh Jang Showroom</small>
            </div>
            <a href="#sales" class="btn btn-sm btn-light border rounded-2 align-self-start align-self-sm-auto" style="font-size: 0.74rem;">
                Export List <i class="bi bi-download ms-1"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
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
@endsection
