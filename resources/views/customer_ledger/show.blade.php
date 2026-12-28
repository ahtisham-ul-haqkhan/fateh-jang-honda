@extends('layouts.app')

@section('title', $customer->name.' Khata — Fateh Jang Honda')
@section('page-title', $customer->name.' — Khata')
@section('page-subtitle', 'All-time Debit / Credit ledger, advances, bike sales, and refunds')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">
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
        .select2-container--bootstrap-5 .select2-selection {
            min-height: 31px;
            padding: 0.18rem 0.5rem;
            font-size: 0.85rem;
            border-radius: 0.25rem;
        }
        .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
            line-height: 1.5;
        }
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
                    <a href="{{ route('customer-ledger.index') }}" class="btn btn-light btn-sm border rounded-2">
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

    <!-- Quick Entry Card: Advance / Payment / Refund + New Bike Sale -->
    @can('customer-ledger.create')
        <div class="vip-card p-3 mb-3">
            <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 border-bottom pb-2 mb-3">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-cash-coin text-honda me-1"></i>Add Payment / Advance / Refund</h2>
                @can('bike-sales.create')
                    <a href="{{ route('bike-sales.create', ['customer_id' => $customer->id]) }}" class="btn btn-dark btn-sm rounded-2 px-3 fw-semibold" style="font-size: 0.75rem;">
                        <i class="bi bi-bicycle me-1"></i> Sale Bike to {{ $customer->name }}
                    </a>
                @endcan
            </div>

            <form action="{{ route('customer-ledger.store', $customer) }}" method="POST" class="row g-2 align-items-end">
                @csrf

                <div class="col-6 col-md-2">
                    <label for="type" class="form-label mb-1 fw-semibold text-muted" style="font-size: 0.7rem;">ENTRY TYPE *</label>
                    <select id="type" name="type" class="form-select form-select-sm bg-light" required>
                        <option value="credit" @selected(old('type') === 'credit')>Payment / Advance (+ Credit)</option>
                        <option value="refund" @selected(old('type') === 'refund')>Cash Refund (- Return)</option>
                    </select>
                </div>

                <div class="col-6 col-md-3">
                    <label for="bike_model_id" class="form-label mb-1 fw-semibold text-muted" style="font-size: 0.7rem;">BIKE MODEL <span class="text-danger">*</span></label>
                    <select id="bike_model_id" name="bike_model_id" class="form-select form-select-sm bg-light select2-ledger-model @error('bike_model_id') is-invalid @enderror" required>
                        <option value="">Select Bike Model...</option>
                        @foreach ($bikeModels as $model)
                            <option value="{{ $model->id }}" data-image="{{ $model->image_url }}" @selected((string) old('bike_model_id') === (string) $model->id)>
                                {{ $model->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label for="amount" class="form-label mb-1 fw-semibold text-muted" style="font-size: 0.7rem;">AMOUNT (PKR) *</label>
                    <input type="number" step="0.01" min="1" id="amount" name="amount" value="{{ old('amount') }}" class="form-control form-control-sm @error('amount') is-invalid @enderror" placeholder="e.g. 20000" required>
                </div>

                <div class="col-6 col-md-2">
                    <label for="transaction_date" class="form-label mb-1 fw-semibold text-muted" style="font-size: 0.7rem;">DATE *</label>
                    <input type="date" id="transaction_date" name="transaction_date" value="{{ old('transaction_date', date('Y-m-d')) }}" class="form-control form-control-sm" required>
                </div>

                <div class="col-6 col-md-3">
                    <label for="payment_method" class="form-label mb-1 fw-semibold text-muted" style="font-size: 0.7rem;">METHOD</label>
                    <select id="payment_method" name="payment_method" class="form-select form-select-sm bg-light">
                        @foreach (['Cash', 'Bank Transfer', 'JazzCash / Easypaisa', 'Cheque'] as $method)
                            <option value="{{ $method }}">{{ $method }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-3">
                    <label for="reference_no" class="form-label mb-1 fw-semibold text-muted" style="font-size: 0.7rem;">DIARY / RECEIPT #</label>
                    <input type="text" id="reference_no" name="reference_no" value="{{ old('reference_no') }}" class="form-control form-control-sm" placeholder="Optional">
                </div>

                <div class="col-12 col-md-7">
                    <label for="notes" class="form-label mb-1 fw-semibold text-muted" style="font-size: 0.7rem;">NOTES</label>
                    <input type="text" id="notes" name="notes" value="{{ old('notes') }}" class="form-control form-control-sm" placeholder="Notes (e.g. Advance for Honda CG 125 booking)">
                </div>

                <div class="col-12 col-md-2">
                    <button type="submit" class="btn btn-honda btn-sm w-100 rounded-2 fw-semibold">
                        <i class="bi bi-plus-lg me-1"></i>Save Entry
                    </button>
                </div>
            </form>
        </div>
    @endcan

    <!-- Full All-Time Khata Table -->
    <div class="vip-card p-2 p-sm-3">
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
                            @php
                                $modelName = $tx->bikeModel?->name ?? $tx->bikeSale?->bikeModel?->name;
                            @endphp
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
                                @can('customer-ledger.delete')
                                    <form action="{{ route('customer-ledger.destroy', $tx) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this khata entry?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border rounded-2 py-1 px-2" title="Delete Entry">
                                            <i class="bi bi-trash3 text-danger"></i>
                                        </button>
                                    </form>
                                @endcan
                            @else
                                <span class="badge bg-light text-muted border" style="font-size: 0.68rem;">Sale Linked</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function () {
            function formatBikeOption(state) {
                if (!state.id) return state.text;
                const img = $(state.element).data('image');
                if (!img) return state.text;
                return $(
                    '<span class="d-inline-flex align-items-center gap-2 py-1">' +
                        '<img src="' + img + '" alt="" class="rounded border bg-white" style="width: 42px; height: 32px; object-fit: contain; padding: 2px;">' +
                        '<span class="fw-semibold">' + state.text + '</span>' +
                    '</span>'
                );
            }

            function formatBikeSelection(state) {
                if (!state.id) return state.text;
                const img = $(state.element).data('image');
                if (!img) return state.text;
                return $(
                    '<span class="d-inline-flex align-items-center gap-2">' +
                        '<img src="' + img + '" alt="" class="rounded border bg-white" style="width: 26px; height: 20px; object-fit: contain; padding: 1px;">' +
                        '<span>' + state.text + '</span>' +
                    '</span>'
                );
            }

            $('.select2-ledger-model').select2({
                theme: 'bootstrap-5',
                placeholder: 'Select Bike Model...',
                width: '100%',
                templateResult: formatBikeOption,
                templateSelection: formatBikeSelection
            });

            $('#customerKhataTable').DataTable({
                scrollX: true,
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
        });
    </script>
@endpush
