@extends('layouts.app')

@section('title', $customer->name.' Khata — Fateh Jang Honda')
@section('page-title', $customer->name.' — Khata')
@section('page-subtitle', 'All-time Debit / Credit ledger, advances, bike sales, and refunds')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <style>
        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            font-size: 0.78rem;
            border-radius: 0.45rem;
            border-color: #CBD5E1;
        }
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            font-size: 0.76rem;
        }
        .page-item.active .page-link {
            background-color: var(--honda-red);
            border-color: var(--honda-red);
        }
        .page-link { color: #1E293B; }
        .dataTables_scrollBody { -webkit-overflow-scrolling: touch; }
    </style>
@endpush

@section('content')
    <!-- Top Summary Bar -->
    <div class="row g-2 g-md-3 mb-3">
        <div class="col-12 col-md-4">
            <div class="vip-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-muted fw-semibold" style="font-size: 0.72rem;">CUSTOMER DETAILS</span>
                        <div class="fw-bold text-dark mt-1" style="font-size: 1rem;">{{ $customer->name }}</div>
                        <div class="text-muted" style="font-size: 0.75rem;">
                            <i class="bi bi-telephone me-1"></i>{{ $customer->phone }}
                            @if ($customer->cnic)
                                &bull; {{ $customer->cnic }}
                            @endif
                        </div>
                    </div>
                    <a href="{{ route('customer-ledger.index') }}" class="btn btn-light btn-sm border rounded-2" title="Back to Khata List">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4">
            <div class="vip-card p-3 h-100">
                <span class="text-muted fw-semibold" style="font-size: 0.72rem;">TOTAL RECEIVED (CREDIT)</span>
                <div class="h5 fw-bold text-success mb-0 mt-1">PKR {{ number_format($totalCredit, 0) }}</div>
                <small class="text-muted" style="font-size: 0.7rem;">Advances &amp; payments</small>
            </div>
        </div>

        <div class="col-6 col-md-4">
            <div class="vip-card p-3 h-100">
                <span class="text-muted fw-semibold" style="font-size: 0.72rem;">NET BALANCE</span>
                @if ($netBalance > 0)
                    <div class="h5 fw-bold text-success mb-0 mt-1">PKR {{ number_format($netBalance, 0) }}</div>
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill" style="font-size: 0.68rem;">Advance Jama</span>
                @elseif ($netBalance < 0)
                    <div class="h5 fw-bold text-danger mb-0 mt-1">PKR {{ number_format(abs($netBalance), 0) }}</div>
                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill" style="font-size: 0.68rem;">Udhar Receivable</span>
                @else
                    <div class="h5 fw-bold text-dark mb-0 mt-1">PKR 0</div>
                    <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill" style="font-size: 0.68rem;">Settled</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Action Bar -->
    @if (auth()->user()?->can('bike-sales.create') || auth()->user()?->can('customer-ledger.create'))
        <div class="vip-card p-2 p-sm-3 mb-3">
            <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
                <div class="small text-muted">
                    Record an <strong>Advance</strong>, <strong>Bike Sale</strong>, <strong>Payment Received</strong>, or <strong>Cash Refund</strong> from one screen.
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('bike-sales.create', ['customer_id' => $customer->id, 'mode' => 'advance']) }}" class="btn btn-outline-success btn-sm rounded-2 fw-semibold">
                        <i class="bi bi-wallet2 me-1"></i> Advance / Payment
                    </a>
                    <a href="{{ route('bike-sales.create', ['customer_id' => $customer->id, 'mode' => 'sale']) }}" class="btn btn-honda btn-sm rounded-2 px-3 fw-semibold">
                        <i class="bi bi-bicycle me-1"></i> New Bike Sale / Entry
                    </a>
                </div>
            </div>
        </div>
    @endif

    <!-- Desktop Table View (md and up) -->
    <div class="vip-card p-3 d-none d-md-block">
        <div class="table-responsive">
            <table id="customerKhataTable" class="table table-hover align-middle w-100 mb-0 text-nowrap">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Reference / Notes</th>
                        <th>Debit (-)</th>
                        <th>Credit (+)</th>
                        <th>Running Balance</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transactions as $tx)
                        @php
                            $bal = (float) $tx->running_balance;
                            $modelName = $tx->bikeModel?->name ?? $tx->bikeSale?->bikeModel?->name;
                        @endphp
                        <tr>
                            <td class="text-muted">{{ $tx->transaction_date?->format('d M Y') }}</td>
                            <td>
                                @if ($tx->type === 'credit')
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill">Credit / Received</span>
                                @elseif ($tx->type === 'refund')
                                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill">Cash Refund</span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill">Bike Sale (Debit)</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $tx->notes ?: ($tx->payment_method ?: '—') }}</div>
                                <div class="d-flex flex-wrap align-items-center gap-1 mt-1">
                                    @if ($modelName)
                                        <span class="badge bg-dark bg-opacity-10 text-dark rounded-pill" style="font-size: 0.68rem;">
                                            <i class="bi bi-bicycle me-1"></i>{{ $modelName }}
                                        </span>
                                    @endif
                                    @if ($tx->reference_no)
                                        <small class="text-muted">Ref: {{ $tx->reference_no }}</small>
                                    @endif
                                </div>
                            </td>
                            <td class="fw-semibold text-danger">
                                {{ $tx->type !== 'credit' ? 'PKR '.number_format((float) $tx->amount, 0) : '—' }}
                            </td>
                            <td class="fw-semibold text-success">
                                {{ $tx->type === 'credit' ? 'PKR '.number_format((float) $tx->amount, 0) : '—' }}
                            </td>
                            <td>
                                @if ($bal > 0)
                                    <span class="fw-bold text-success">+ PKR {{ number_format($bal, 0) }} (Adv)</span>
                                @elseif ($bal < 0)
                                    <span class="fw-bold text-danger">- PKR {{ number_format(abs($bal), 0) }} (Udhar)</span>
                                @else
                                    <span class="fw-bold text-dark">PKR 0</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if (! $tx->bike_sale_id)
                                    @if (auth()->user()?->isSuperAdmin())
                                        <form action="{{ route('customer-ledger.destroy', $tx) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this khata entry?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light border rounded-2 py-1 px-2" title="Delete Entry">
                                                <i class="bi bi-trash3 text-danger"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                @else
                                    <span class="badge bg-light text-muted border" style="font-size: 0.68rem;">Sale Linked</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Mobile Box / Card View (< md): Credit Left, Debit Right -->
    <div class="d-md-none">
        <div class="mb-2">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                <input type="search" id="mobileKhataSearch" class="form-control bg-white border-start-0" placeholder="Search khata entries...">
            </div>
        </div>

        <div class="d-flex flex-column gap-2" id="mobileKhataCards">
            @forelse ($transactions as $tx)
                @php
                    $bal = (float) $tx->running_balance;
                    $modelName = $tx->bikeModel?->name ?? $tx->bikeSale?->bikeModel?->name;
                    $isCredit = $tx->type === 'credit';
                @endphp
                <div class="vip-card p-3 mobile-khata-card" data-search="{{ strtolower(($tx->notes ?? '').' '.($tx->reference_no ?? '').' '.($modelName ?? '').' '.($tx->transaction_date?->format('d M Y') ?? '')) }}">
                    <!-- Top Row: Date, Type Badge & Delete -->
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <div class="d-flex flex-wrap align-items-center gap-1">
                            <span class="text-muted fw-semibold" style="font-size: 0.72rem;">{{ $tx->transaction_date?->format('d M Y') }}</span>
                            @if ($isCredit)
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill" style="font-size: 0.66rem;">Credit</span>
                            @elseif ($tx->type === 'refund')
                                <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill" style="font-size: 0.66rem;">Refund</span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill" style="font-size: 0.66rem;">Bike Sale</span>
                            @endif
                        </div>

                        @if (! $tx->bike_sale_id)
                            @if (auth()->user()?->isSuperAdmin())
                                <form action="{{ route('customer-ledger.destroy', $tx) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this khata entry?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border rounded-2 py-0 px-2" title="Delete Entry">
                                        <i class="bi bi-trash3 text-danger" style="font-size: 0.75rem;"></i>
                                    </button>
                                </form>
                            @endif
                        @else
                            <span class="badge bg-light text-muted border" style="font-size: 0.64rem;">Sale Linked</span>
                        @endif
                    </div>

                    <!-- Notes & Bike Model -->
                    <div class="fw-semibold text-dark mb-1" style="font-size: 0.84rem;">
                        {{ $tx->notes ?: ($tx->payment_method ?: '—') }}
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-1 mb-2">
                        @if ($modelName)
                            <span class="badge bg-dark bg-opacity-10 text-dark rounded-pill" style="font-size: 0.68rem;">
                                <i class="bi bi-bicycle me-1"></i>{{ $modelName }}
                            </span>
                        @endif
                        @if ($tx->reference_no)
                            <small class="text-muted" style="font-size: 0.7rem;">Ref: {{ $tx->reference_no }}</small>
                        @endif
                    </div>

                    <!-- Credit (Left) & Debit (Right) Boxes -->
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <div class="rounded-3 p-2 h-100 border {{ $isCredit ? 'bg-success bg-opacity-10 border-success border-opacity-25' : 'bg-light' }}">
                                <div class="text-muted fw-semibold" style="font-size: 0.65rem;">CREDIT (+)</div>
                                <div class="fw-bold {{ $isCredit ? 'text-success' : 'text-muted' }}" style="font-size: 0.86rem;">
                                    {{ $isCredit ? 'PKR '.number_format((float) $tx->amount, 0) : '—' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="rounded-3 p-2 h-100 border {{ ! $isCredit ? 'bg-danger bg-opacity-10 border-danger border-opacity-25' : 'bg-light' }}">
                                <div class="text-muted fw-semibold" style="font-size: 0.65rem;">DEBIT (-)</div>
                                <div class="fw-bold {{ ! $isCredit ? 'text-danger' : 'text-muted' }}" style="font-size: 0.86rem;">
                                    {{ ! $isCredit ? 'PKR '.number_format((float) $tx->amount, 0) : '—' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Running Balance Footer -->
                    <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                        <span class="text-muted fw-semibold" style="font-size: 0.72rem;">Running Balance</span>
                        @if ($bal > 0)
                            <span class="fw-bold text-success" style="font-size: 0.82rem;">+ PKR {{ number_format($bal, 0) }} (Adv)</span>
                        @elseif ($bal < 0)
                            <span class="fw-bold text-danger" style="font-size: 0.82rem;">- PKR {{ number_format(abs($bal), 0) }} (Udhar)</span>
                        @else
                            <span class="fw-bold text-dark" style="font-size: 0.82rem;">PKR 0</span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="vip-card p-4 text-center text-muted small">
                    No khata entries found for this customer yet.
                </div>
            @endforelse
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#customerKhataTable').DataTable({
                autoWidth: false,
                pageLength: 25,
                lengthMenu: [10, 25, 50, 100],
                order: [],
                columnDefs: [{ orderable: false, targets: [6] }],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search khata..."
                }
            });

            document.getElementById('mobileKhataSearch')?.addEventListener('input', function () {
                const q = (this.value || '').trim().toLowerCase();
                document.querySelectorAll('.mobile-khata-card').forEach(function (card) {
                    const hay = card.dataset.search || '';
                    card.classList.toggle('d-none', q !== '' && !hay.includes(q));
                });
            });
        });
    </script>
@endpush
