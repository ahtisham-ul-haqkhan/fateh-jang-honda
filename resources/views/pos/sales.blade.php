@extends('layouts.app')

@section('title', 'POS Sales — Fateh Jang Honda')
@section('page-title', 'POS Sales History')
@section('page-subtitle', 'All spare parts counter bills and thermal receipts')

@section('page-actions')
    @can('pos.view')
        <a href="{{ route('pos.index') }}" class="btn btn-honda btn-sm rounded-2 px-3 py-1 fw-semibold" style="font-size: 0.78rem;">
            <i class="bi bi-upc-scan me-1"></i> Open POS Terminal
        </a>
    @endcan
@endsection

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
    </style>
@endpush

@section('content')
    <div class="vip-card p-2 p-sm-3">
        <div class="table-responsive">
            <table id="posSalesTable" class="table table-hover align-middle w-100 mb-0 text-nowrap">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Invoice #</th>
                        <th>Date &amp; Time</th>
                        <th>Customer</th>
                        <th>Mechanic</th>
                        <th>Items</th>
                        <th>Total Bill</th>
                        <th>Cashier</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sales as $sale)
                        <tr>
                            <td class="fw-semibold">{{ $loop->iteration }}</td>
                            <td>
                                <span class="badge bg-light text-dark border fw-semibold">{{ $sale->invoice_number }}</span>
                            </td>
                            <td class="text-muted">{{ $sale->sold_at->timezone('Asia/Karachi')->format('d M Y, h:i A') }}</td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $sale->customer_name }}</div>
                                <small class="text-muted">{{ $sale->customer_type === 'registered' ? 'Registered' : 'Walk-in' }}</small>
                            </td>
                            <td class="text-muted">
                                @if ($sale->mechanic)
                                    {{ $sale->mechanic->name }}
                                    @if ((float) $sale->labor_fee > 0)
                                        <small class="d-block text-dark">Mazdoori: PKR {{ number_format((float) $sale->labor_fee, 0) }}</small>
                                    @endif
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary bg-opacity-10 text-dark rounded-pill px-2 py-1">
                                    {{ $sale->items_count }} {{ $sale->items_count === 1 ? 'item' : 'items' }}
                                </span>
                            </td>
                            <td class="fw-bold text-dark">PKR {{ number_format((float) $sale->grand_total, 2) }}</td>
                            <td class="text-muted">{{ $sale->creator?->name ?? 'Admin' }}</td>
                            <td class="text-end text-nowrap">
                                @if (auth()->user()?->isSuperAdmin())
                                    <a href="{{ route('pos.edit', $sale) }}" class="btn btn-sm btn-light border rounded-2 px-2 py-1 me-1" title="Edit Invoice">
                                        <i class="bi bi-pencil-square text-primary"></i>
                                    </a>
                                @endif
                                <a href="{{ route('pos.receipt', $sale) }}" target="_blank" class="btn btn-outline-honda btn-sm rounded-2 px-2 py-1" title="View / Print Receipt">
                                    <i class="bi bi-receipt"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#posSalesTable').DataTable({
                autoWidth: false,
                pageLength: 10,
                lengthMenu: [10, 25, 50],
                order: [],
                columnDefs: [{ orderable: false, targets: [8] }],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search invoice or customer..."
                }
            });
        });
    </script>
@endpush
