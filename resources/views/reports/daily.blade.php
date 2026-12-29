@extends('layouts.app')

@section('title', 'Daily Sales Report — Fateh Jang Honda')
@section('page-title', 'Daily Sales Report')
@section('page-subtitle', 'Showroom motorcycles & spare parts POS daily closing summary')

@push('styles')
    <style>
        .report-kpi-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            flex-shrink: 0;
        }
        .report-section-badge {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.03em;
        }
        @media print {
            .honda-sidebar,
            .honda-topbar,
            .report-filter-bar,
            footer {
                display: none !important;
            }
            .app-main {
                margin: 0 !important;
                width: 100% !important;
            }
            body {
                background: #fff !important;
            }
            .vip-card {
                box-shadow: none !important;
                border: 1px solid #CBD5E1 !important;
                break-inside: avoid;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $todayDate = now('Asia/Karachi')->toDateString();
        $yesterdayDate = now('Asia/Karachi')->subDay()->toDateString();
        $displayDate = \Carbon\Carbon::parse($selectedDate, 'Asia/Karachi')->format('l, d M Y');
    @endphp

    <!-- Filter & Print Toolbar -->
    <div class="vip-card p-2 p-sm-3 mb-3 report-filter-bar">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
            <form action="{{ route('reports.daily') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2">
                <div class="input-group input-group-sm" style="width: auto;">
                    <span class="input-group-text bg-light fw-semibold text-muted" style="font-size: 0.74rem;">
                        <i class="bi bi-calendar3 me-1"></i> Date
                    </span>
                    <input type="date" name="date" value="{{ $selectedDate }}" class="form-control form-control-sm" onchange="this.form.submit()">
                </div>

                <a href="{{ route('reports.daily', ['date' => $todayDate]) }}"
                   class="btn btn-sm rounded-2 {{ $selectedDate === $todayDate ? 'btn-honda' : 'btn-light border' }}"
                   style="font-size: 0.74rem;">
                    Today
                </a>
                <a href="{{ route('reports.daily', ['date' => $yesterdayDate]) }}"
                   class="btn btn-sm rounded-2 {{ $selectedDate === $yesterdayDate ? 'btn-honda' : 'btn-light border' }}"
                   style="font-size: 0.74rem;">
                    Yesterday
                </a>
            </form>

            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-light text-dark border px-2 py-1" style="font-size: 0.74rem;">
                    <i class="bi bi-clock me-1 text-danger"></i>{{ $displayDate }}
                </span>
                <button type="button" id="downloadPdfBtn" class="btn btn-honda btn-sm rounded-2 px-3 fw-semibold" onclick="downloadDailyPdf()" style="font-size: 0.76rem;">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Download PDF
                </button>
                <button type="button" class="btn btn-dark btn-sm rounded-2 px-3 fw-semibold" onclick="window.print()" style="font-size: 0.76rem;">
                    <i class="bi bi-printer me-1"></i> Print Report
                </button>
            </div>
        </div>
    </div>

    <!-- Print-Only Report Header -->
    <div class="d-none d-print-block text-center mb-3 pb-2 border-bottom">
        <h4 class="fw-bold mb-0">FATEH JANG HONDA — DAILY SALES REPORT</h4>
        <div class="text-muted small">{{ $displayDate }} &bull; Kohat Road, Fateh Jang, Attock</div>
    </div>

    <!-- Top Summary KPI Cards -->
    <div class="row g-2 g-md-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="vip-card p-3 h-100">
                <div class="d-flex align-items-start justify-content-between gap-2">
                    <div>
                        <span class="text-muted fw-semibold" style="font-size: 0.74rem;">Bike Sales</span>
                        <div class="h5 fw-bold mb-0 mt-1 text-dark">PKR {{ number_format($summary['bike_total'], 0) }}</div>
                        <small class="text-muted" style="font-size: 0.7rem;">{{ $summary['bike_units'] }} {{ $summary['bike_units'] === 1 ? 'Unit' : 'Units' }} Sold</small>
                    </div>
                    <div class="report-kpi-icon bg-honda-soft">
                        <i class="bi bi-bicycle"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="vip-card p-3 h-100">
                <div class="d-flex align-items-start justify-content-between gap-2">
                    <div>
                        <span class="text-muted fw-semibold" style="font-size: 0.74rem;">Spare Parts (POS)</span>
                        <div class="h5 fw-bold mb-0 mt-1 text-dark">PKR {{ number_format($summary['pos_total'], 0) }}</div>
                        <small class="text-muted" style="font-size: 0.7rem;">{{ $summary['pos_count'] }} {{ $summary['pos_count'] === 1 ? 'Invoice' : 'Invoices' }}</small>
                    </div>
                    <div class="report-kpi-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-upc-scan"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="vip-card p-3 h-100">
                <div class="d-flex align-items-start justify-content-between gap-2">
                    <div>
                        <span class="text-muted fw-semibold" style="font-size: 0.74rem;">Total Billed Sales</span>
                        <div class="h5 fw-bold mb-0 mt-1 text-danger">PKR {{ number_format($summary['combined_total'], 0) }}</div>
                        <small class="text-muted" style="font-size: 0.7rem;">Bikes + Parts (Cash &amp; Udhar)</small>
                    </div>
                    <div class="report-kpi-icon bg-dark bg-opacity-10 text-dark">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="vip-card p-3 h-100">
                <div class="d-flex align-items-start justify-content-between gap-2">
                    <div>
                        <span class="text-muted fw-semibold" style="font-size: 0.74rem;">Cash Received</span>
                        <div class="h5 fw-bold mb-0 mt-1 text-success">PKR {{ number_format($summary['combined_cash'], 0) }}</div>
                        <small class="text-muted" style="font-size: 0.7rem;">
                            Khata: {{ number_format($summary['bike_cash_collected'], 0) }} &bull; POS: {{ number_format($summary['pos_cash_collected'], 0) }}
                        </small>
                    </div>
                    <div class="report-kpi-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION 1 (TOP): BIKES SALES REPORT -->
    <div class="vip-card overflow-hidden mb-3">
        <div class="p-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2 bg-white">
            <div class="d-flex align-items-center gap-2">
                <span class="report-kpi-icon bg-honda-soft" style="width: 32px; height: 32px; font-size: 0.9rem;">
                    <i class="bi bi-bicycle"></i>
                </span>
                <div>
                    <h3 class="fw-bold mb-0" style="font-size: 0.92rem;">1. Motorcycle / Bike Sales</h3>
                    <small class="text-muted" style="font-size: 0.72rem;">Showroom bike invoices recorded on {{ $displayDate }}</small>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-honda-soft rounded-pill px-2 py-1 report-section-badge">
                    {{ $summary['bike_units'] }} {{ $summary['bike_units'] === 1 ? 'Unit' : 'Units' }}
                </span>
                <span class="badge bg-dark text-white rounded-pill px-2 py-1 report-section-badge">
                    PKR {{ number_format($summary['bike_total'], 0) }}
                </span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-nowrap">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Sales #</th>
                        <th>Customer</th>
                        <th>Bike Model</th>
                        <th>Color / Chassis / Engine</th>
                        <th class="text-end">Sale Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bikeSales as $sale)
                        <tr>
                            <td class="fw-semibold">{{ $loop->iteration }}</td>
                            <td>
                                <span class="badge bg-light text-dark border fw-semibold">{{ $sale->sales_number }}</span>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $sale->customer?->name ?? '—' }}</div>
                                <small class="text-muted">{{ $sale->customer?->phone ?? '' }}</small>
                            </td>
                            <td class="fw-medium">{{ $sale->bikeModel?->name ?? '—' }}</td>
                            <td class="text-muted" style="font-size: 0.76rem;">
                                {{ $sale->color ?: '—' }}
                                @if ($sale->chassis_no || $sale->engine_no)
                                    <div class="small">CH: {{ $sale->chassis_no ?: '—' }} &bull; EN: {{ $sale->engine_no ?: '—' }}</div>
                                @endif
                            </td>
                            <td class="text-end fw-bold text-dark">PKR {{ number_format((float) $sale->sale_amount, 0) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4" style="font-size: 0.82rem;">
                                No motorcycle sales recorded on this date.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($bikeSales->isNotEmpty())
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="5" class="text-end text-muted">Total Bike Sales ({{ $summary['bike_units'] }} Units):</th>
                            <th class="text-end text-danger fw-bold">PKR {{ number_format($summary['bike_total'], 0) }}</th>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>

    <!-- SECTION 2 (BOTTOM): SPARE PARTS POS SALES REPORT -->
    <div class="vip-card overflow-hidden">
        <div class="p-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2 bg-white">
            <div class="d-flex align-items-center gap-2">
                <span class="report-kpi-icon bg-primary bg-opacity-10 text-primary" style="width: 32px; height: 32px; font-size: 0.9rem;">
                    <i class="bi bi-upc-scan"></i>
                </span>
                <div>
                    <h3 class="fw-bold mb-0" style="font-size: 0.92rem;">2. Spare Parts Counter Sales (POS)</h3>
                    <small class="text-muted" style="font-size: 0.72rem;">Spare parts bills, mechanic mazdoori, GST &amp; net totals on {{ $displayDate }}</small>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2 py-1 report-section-badge">
                    {{ $summary['pos_count'] }} {{ $summary['pos_count'] === 1 ? 'Bill' : 'Bills' }}
                </span>
                <span class="badge bg-dark text-white rounded-pill px-2 py-1 report-section-badge">
                    PKR {{ number_format($summary['pos_total'], 0) }}
                </span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-nowrap">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Invoice #</th>
                        <th>Time</th>
                        <th>Customer</th>
                        <th>Parts Sold</th>
                        <th>Mechanic / Mazdoori</th>
                        <th class="text-end">Tax (GST)</th>
                        <th class="text-end">Discount</th>
                        <th class="text-end">Net Bill</th>
                        @can('pos.sales')
                            <th class="text-end d-print-none">Receipt</th>
                        @endcan
                    </tr>
                </thead>
                <tbody>
                    @forelse ($posSales as $posSale)
                        <tr>
                            <td class="fw-semibold">{{ $loop->iteration }}</td>
                            <td>
                                <span class="badge bg-light text-dark border fw-semibold">{{ $posSale->invoice_number }}</span>
                            </td>
                            <td class="text-muted">{{ $posSale->sold_at->timezone('Asia/Karachi')->format('h:i A') }}</td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $posSale->customer_name }}</div>
                                <small class="text-muted">{{ $posSale->customer_type === 'registered' ? 'Registered' : 'Walk-in' }}</small>
                            </td>
                            <td style="white-space: normal; min-width: 190px; font-size: 0.76rem;">
                                @forelse ($posSale->items as $item)
                                    <div>
                                        <span class="fw-medium text-dark">{{ $item->part_name }}</span>
                                        <span class="text-muted">&times; {{ $item->quantity }}</span>
                                    </div>
                                @empty
                                    <span class="text-muted">Labor Only</span>
                                @endforelse
                            </td>
                            <td class="text-muted" style="font-size: 0.76rem;">
                                @if ($posSale->mechanic)
                                    <div class="fw-medium text-dark">{{ $posSale->mechanic->name }}</div>
                                    @if ((float) $posSale->labor_fee > 0)
                                        <small>PKR {{ number_format((float) $posSale->labor_fee, 0) }}</small>
                                    @endif
                                @else
                                    —
                                @endif
                            </td>
                            <td class="text-end text-muted">PKR {{ number_format((float) $posSale->tax_total, 2) }}</td>
                            <td class="text-end text-muted">PKR {{ number_format((float) $posSale->discount, 0) }}</td>
                            <td class="text-end fw-bold text-dark">PKR {{ number_format((float) $posSale->grand_total, 2) }}</td>
                            @can('pos.sales')
                                <td class="text-end d-print-none">
                                    <a href="{{ route('pos.receipt', $posSale) }}" target="_blank" class="btn btn-outline-honda btn-sm rounded-2 px-2 py-0" title="View Receipt">
                                        <i class="bi bi-receipt"></i>
                                    </a>
                                </td>
                            @endcan
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()?->can('pos.sales') ? 10 : 9 }}" class="text-center text-muted py-4" style="font-size: 0.82rem;">
                                No spare parts POS sales recorded on this date.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($posSales->isNotEmpty())
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="6" class="text-end text-muted">
                                Total POS ({{ $summary['pos_count'] }} Bills &bull; Mazdoori: PKR {{ number_format($summary['pos_labor'], 0) }}):
                            </th>
                            <th class="text-end text-muted">PKR {{ number_format($summary['pos_tax'], 2) }}</th>
                            <th class="text-end text-muted">PKR {{ number_format($summary['pos_discount'], 0) }}</th>
                            <th class="text-end text-danger fw-bold">PKR {{ number_format($summary['pos_total'], 2) }}</th>
                            @can('pos.sales')
                                <th class="d-print-none"></th>
                            @endcan
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>

    <!-- Off-Screen A4 Honda-Branded PDF Template -->
    <div style="position: fixed; left: -9999px; top: 0; width: 710px; z-index: -1;">
        <div id="pdfReportTemplate" style="width: 710px; box-sizing: border-box; background: #ffffff; padding: 16px; font-family: 'Plus Jakarta Sans', Arial, sans-serif; color: #0F172A; border: 2px solid #CC0000; border-top: 8px solid #CC0000; border-left: 6px solid #CC0000;">
            <!-- Centered Honda Logo & Header -->
            <div style="text-align: center; padding-bottom: 12px; border-bottom: 2px solid #CC0000; margin-bottom: 14px;">
                <img src="{{ asset('images/honda-logo.png') }}" alt="Honda" style="height: 46px; object-fit: contain; margin-bottom: 6px;">
                <div style="font-size: 18px; font-weight: 800; letter-spacing: 1px; color: #111317;">
                    FATEH JANG <span style="color: #CC0000;">HONDA</span>
                </div>
                <div style="font-size: 10px; color: #475569; font-weight: 600; margin-top: 2px;">
                    3S AUTHORIZED DEALERSHIP &bull; KOHAT ROAD, FATEH JANG, ATTOCK &bull; 0301-5116687 / 0335-5116687
                </div>
                <div style="display: inline-block; margin-top: 8px; background: #CC0000; color: #ffffff; font-size: 11px; font-weight: 700; padding: 4px 14px; border-radius: 999px; letter-spacing: 0.5px;">
                    DAILY SALES REPORT &mdash; {{ strtoupper($displayDate) }}
                </div>
            </div>

            <!-- Summary KPIs Strip -->
            <table style="width: 100%; border-collapse: separate; border-spacing: 8px 0; margin: 0 -8px 14px;">
                <tr>
                    <td style="width: 25%; border: 1px solid #E2E8F0; border-left: 3px solid #CC0000; border-radius: 6px; padding: 8px 10px; background: #FFFBFB;">
                        <div style="font-size: 9px; color: #64748B; font-weight: 700; text-transform: uppercase;">Bike Sales ({{ $summary['bike_units'] }})</div>
                        <div style="font-size: 13px; font-weight: 800; color: #111317; margin-top: 2px;">PKR {{ number_format($summary['bike_total'], 0) }}</div>
                    </td>
                    <td style="width: 25%; border: 1px solid #E2E8F0; border-left: 3px solid #1E293B; border-radius: 6px; padding: 8px 10px; background: #F8FAFC;">
                        <div style="font-size: 9px; color: #64748B; font-weight: 700; text-transform: uppercase;">Parts POS ({{ $summary['pos_count'] }})</div>
                        <div style="font-size: 13px; font-weight: 800; color: #111317; margin-top: 2px;">PKR {{ number_format($summary['pos_total'], 0) }}</div>
                    </td>
                    <td style="width: 25%; border: 1px solid #E2E8F0; border-left: 3px solid #CC0000; border-radius: 6px; padding: 8px 10px; background: #FFF5F5;">
                        <div style="font-size: 9px; color: #CC0000; font-weight: 700; text-transform: uppercase;">Total Billed Sales</div>
                        <div style="font-size: 13px; font-weight: 800; color: #CC0000; margin-top: 2px;">PKR {{ number_format($summary['combined_total'], 0) }}</div>
                    </td>
                    <td style="width: 25%; border: 1px solid #E2E8F0; border-left: 3px solid #10B981; border-radius: 6px; padding: 8px 10px; background: #F0FDF4;">
                        <div style="font-size: 9px; color: #059669; font-weight: 700; text-transform: uppercase;">Cash Received</div>
                        <div style="font-size: 13px; font-weight: 800; color: #059669; margin-top: 2px;">PKR {{ number_format($summary['combined_cash'], 0) }}</div>
                    </td>
                </tr>
            </table>

            <!-- PDF Section 1: Motorcycle / Bike Sales -->
            <div style="margin-bottom: 14px;">
                <div style="background: #CC0000; color: #ffffff; padding: 5px 10px; font-size: 11px; font-weight: 700; border-radius: 4px 4px 0 0; display: flex; justify-content: space-between;">
                    <span>1. MOTORCYCLE / BIKE SALES</span>
                    <span>{{ $summary['bike_units'] }} Units &bull; PKR {{ number_format($summary['bike_total'], 0) }}</span>
                </div>
                <table style="width: 100%; border-collapse: collapse; font-size: 9.5px; border: 1px solid #CBD5E1;">
                    <thead>
                        <tr style="background: #F1F5F9; color: #1E293B;">
                            <th style="border: 1px solid #CBD5E1; padding: 5px; text-align: left; width: 5%;">#</th>
                            <th style="border: 1px solid #CBD5E1; padding: 5px; text-align: left; width: 16%;">Sales #</th>
                            <th style="border: 1px solid #CBD5E1; padding: 5px; text-align: left; width: 25%;">Customer</th>
                            <th style="border: 1px solid #CBD5E1; padding: 5px; text-align: left; width: 20%;">Bike Model</th>
                            <th style="border: 1px solid #CBD5E1; padding: 5px; text-align: left; width: 19%;">Color / Chassis</th>
                            <th style="border: 1px solid #CBD5E1; padding: 5px; text-align: right; width: 15%;">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bikeSales as $sale)
                            <tr>
                                <td style="border: 1px solid #E2E8F0; padding: 5px;">{{ $loop->iteration }}</td>
                                <td style="border: 1px solid #E2E8F0; padding: 5px; font-weight: 700;">{{ $sale->sales_number }}</td>
                                <td style="border: 1px solid #E2E8F0; padding: 5px;">
                                    <strong>{{ $sale->customer?->name ?? '—' }}</strong>
                                    @if ($sale->customer?->phone)
                                        <br><span style="color: #64748B; font-size: 8.5px;">{{ $sale->customer->phone }}</span>
                                    @endif
                                </td>
                                <td style="border: 1px solid #E2E8F0; padding: 5px;">{{ $sale->bikeModel?->name ?? '—' }}</td>
                                <td style="border: 1px solid #E2E8F0; padding: 5px; color: #475569;">
                                    {{ $sale->color ?: '—' }}
                                    @if ($sale->chassis_no)
                                        <br><span style="font-size: 8.5px;">CH: {{ $sale->chassis_no }}</span>
                                    @endif
                                </td>
                                <td style="border: 1px solid #E2E8F0; padding: 5px; text-align: right; font-weight: 700;">PKR {{ number_format((float) $sale->sale_amount, 0) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="border: 1px solid #E2E8F0; padding: 10px; text-align: center; color: #64748B;">No motorcycle sales recorded on this date.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if ($bikeSales->isNotEmpty())
                        <tfoot>
                            <tr style="background: #FFF5F5; font-weight: 700;">
                                <td colspan="5" style="border: 1px solid #CBD5E1; padding: 5px; text-align: right;">Total Bike Sales ({{ $summary['bike_units'] }} Units):</td>
                                <td style="border: 1px solid #CBD5E1; padding: 5px; text-align: right; color: #CC0000;">PKR {{ number_format($summary['bike_total'], 0) }}</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>

            <!-- PDF Section 2: Spare Parts Counter Sales (POS) -->
            <div style="margin-bottom: 14px;">
                <div style="background: #111317; color: #ffffff; padding: 5px 10px; font-size: 11px; font-weight: 700; border-radius: 4px 4px 0 0; border-left: 4px solid #CC0000; display: flex; justify-content: space-between;">
                    <span>2. SPARE PARTS COUNTER SALES (POS)</span>
                    <span>{{ $summary['pos_count'] }} Bills &bull; PKR {{ number_format($summary['pos_total'], 0) }}</span>
                </div>
                <table style="width: 100%; border-collapse: collapse; font-size: 9px; border: 1px solid #CBD5E1;">
                    <thead>
                        <tr style="background: #F1F5F9; color: #1E293B;">
                            <th style="border: 1px solid #CBD5E1; padding: 5px; text-align: left; width: 4%;">#</th>
                            <th style="border: 1px solid #CBD5E1; padding: 5px; text-align: left; width: 10%;">Inv #</th>
                            <th style="border: 1px solid #CBD5E1; padding: 5px; text-align: left; width: 10%;">Time</th>
                            <th style="border: 1px solid #CBD5E1; padding: 5px; text-align: left; width: 18%;">Customer</th>
                            <th style="border: 1px solid #CBD5E1; padding: 5px; text-align: left; width: 28%;">Parts Sold</th>
                            <th style="border: 1px solid #CBD5E1; padding: 5px; text-align: right; width: 9%;">Tax</th>
                            <th style="border: 1px solid #CBD5E1; padding: 5px; text-align: right; width: 8%;">Disc</th>
                            <th style="border: 1px solid #CBD5E1; padding: 5px; text-align: right; width: 13%;">Net Bill</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($posSales as $posSale)
                            <tr>
                                <td style="border: 1px solid #E2E8F0; padding: 4px 5px;">{{ $loop->iteration }}</td>
                                <td style="border: 1px solid #E2E8F0; padding: 4px 5px; font-weight: 700;">{{ $posSale->invoice_number }}</td>
                                <td style="border: 1px solid #E2E8F0; padding: 4px 5px; color: #475569;">{{ $posSale->sold_at->timezone('Asia/Karachi')->format('h:i A') }}</td>
                                <td style="border: 1px solid #E2E8F0; padding: 4px 5px;">
                                    <strong>{{ $posSale->customer_name }}</strong>
                                    @if ($posSale->mechanic)
                                        <br><span style="color: #64748B; font-size: 8px;">Mech: {{ $posSale->mechanic->name }}</span>
                                    @endif
                                </td>
                                <td style="border: 1px solid #E2E8F0; padding: 4px 5px;">
                                    @forelse ($posSale->items as $item)
                                        <div>{{ $item->part_name }} &times; {{ $item->quantity }}</div>
                                    @empty
                                        <span style="color: #64748B;">Labor Only</span>
                                    @endforelse
                                </td>
                                <td style="border: 1px solid #E2E8F0; padding: 4px 5px; text-align: right;">{{ number_format((float) $posSale->tax_total, 2) }}</td>
                                <td style="border: 1px solid #E2E8F0; padding: 4px 5px; text-align: right;">{{ number_format((float) $posSale->discount, 0) }}</td>
                                <td style="border: 1px solid #E2E8F0; padding: 4px 5px; text-align: right; font-weight: 700;">PKR {{ number_format((float) $posSale->grand_total, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" style="border: 1px solid #E2E8F0; padding: 10px; text-align: center; color: #64748B;">No spare parts POS sales recorded on this date.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if ($posSales->isNotEmpty())
                        <tfoot>
                            <tr style="background: #F8FAFC; font-weight: 700;">
                                <td colspan="5" style="border: 1px solid #CBD5E1; padding: 5px; text-align: right;">Total POS ({{ $summary['pos_count'] }} Bills):</td>
                                <td style="border: 1px solid #CBD5E1; padding: 5px; text-align: right;">{{ number_format($summary['pos_tax'], 2) }}</td>
                                <td style="border: 1px solid #CBD5E1; padding: 5px; text-align: right;">{{ number_format($summary['pos_discount'], 0) }}</td>
                                <td style="border: 1px solid #CBD5E1; padding: 5px; text-align: right; color: #CC0000;">PKR {{ number_format($summary['pos_total'], 2) }}</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>

            <!-- PDF Footer -->
            <div style="border-top: 1px solid #CBD5E1; padding-top: 8px; display: flex; justify-content: space-between; font-size: 9px; color: #64748B;">
                <span>Generated: {{ now('Asia/Karachi')->format('d M Y, h:i A') }} &bull; Fateh Jang Honda 3S Showroom</span>
                <span>Authorized Signature: _______________________</span>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        function downloadDailyPdf() {
            const btn = document.getElementById('downloadPdfBtn');
            const element = document.getElementById('pdfReportTemplate');
            if (!element || typeof html2pdf === 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'PDF Library Unavailable',
                    text: 'Please check your internet connection and try again.',
                    confirmButtonColor: '#CC0000'
                });
                return;
            }

            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Generating PDF...';
            }

            const options = {
                margin: [8, 8, 8, 8],
                filename: 'Fateh_Jang_Honda_Daily_Report_{{ $selectedDate }}.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2, useCORS: true, logging: false },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };

            html2pdf().set(options).from(element).save().then(function () {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bi bi-file-earmark-pdf me-1"></i> Download PDF';
                }
            }).catch(function () {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bi bi-file-earmark-pdf me-1"></i> Download PDF';
                }
                Swal.fire({
                    icon: 'error',
                    title: 'PDF Generation Failed',
                    text: 'Could not generate PDF. Please try Print Report instead.',
                    confirmButtonColor: '#CC0000'
                });
            });
        }
    </script>
@endpush
