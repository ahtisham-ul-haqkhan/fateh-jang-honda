@extends('layouts.app')

@section('title', 'Parts Inventory — Fateh Jang Honda')
@section('page-title', 'Parts Inventory')
@section('page-subtitle', 'Manage spare parts stock allocations, GST rates, and POS sale prices')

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
    <div class="vip-card p-2 p-sm-3 mb-3">
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
            <div class="small text-muted">
                Stock additions automatically update <strong>Available Stock</strong> and <strong>POS Sale Price</strong>.
            </div>
            @can('inventory.create')
                <a href="{{ route('inventory.create') }}" class="btn btn-honda btn-sm rounded-2 px-3 fw-semibold">
                    <i class="bi bi-plus-circle me-1"></i> Add Stock
                </a>
            @endcan
        </div>
    </div>

    <div class="vip-card p-2 p-sm-3">
        <div class="table-responsive">
            <table id="inventoryTable" class="table table-hover align-middle w-100 mb-0 text-nowrap">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Allocation Date</th>
                        <th>Part #</th>
                        <th>Part Name</th>
                        <th>Qty Added</th>
                        <th>Purchase Price</th>
                        <th>GST</th>
                        <th>POS Sale Price</th>
                        <th>Current Stock</th>
                        <th>Remarks</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($entries as $entry)
                        <tr>
                            <td class="fw-semibold">{{ $loop->iteration }}</td>
                            <td class="text-muted">{{ $entry->allocation_date?->format('d M Y') }}</td>
                            <td>
                                <code class="bg-light px-2 py-1 rounded text-dark fw-semibold" style="font-size: 0.74rem;">
                                    {{ $entry->sparePart?->part_number ?? '—' }}
                                </code>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $entry->sparePart?->name ?? '—' }}</div>
                                <small class="text-muted">{{ $entry->sparePart?->bikeModel?->name ?? '' }}</small>
                            </td>
                            <td>
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1">
                                    +{{ $entry->quantity }}
                                </span>
                            </td>
                            <td class="text-dark">PKR {{ number_format((float) $entry->purchase_price, 0) }}</td>
                            <td class="text-muted">
                                {{ rtrim(rtrim(number_format((float) $entry->gst_percentage, 2), '0'), '.') }}%
                                <small class="d-block">(PKR {{ number_format((float) $entry->gst_amount, 2) }})</small>
                            </td>
                            <td class="fw-bold text-danger">PKR {{ number_format((float) $entry->sale_price, 0) }}</td>
                            <td>
                                <span class="badge bg-dark bg-opacity-10 text-dark rounded-pill px-2 py-1">
                                    {{ $entry->sparePart?->stock_qty ?? 0 }} Units
                                </span>
                            </td>
                            <td class="text-muted">{{ $entry->remarks ?: '—' }}</td>
                            <td class="text-end text-nowrap">
                                @if (auth()->user()?->isSuperAdmin())
                                    <a href="{{ route('inventory.edit', $entry) }}" class="btn btn-sm btn-light border rounded-2 py-1 px-2" title="Edit Stock Entry">
                                        <i class="bi bi-pencil-square text-primary"></i>
                                    </a>
                                    <form action="{{ route('inventory.destroy', $entry) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this stock entry and revert quantity?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border rounded-2 py-1 px-2" title="Delete Entry">
                                            <i class="bi bi-trash3 text-danger"></i>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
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
            $('#inventoryTable').DataTable({
                autoWidth: false,
                pageLength: 10,
                lengthMenu: [10, 25, 50],
                order: [],
                columnDefs: [{ orderable: false, targets: [10] }],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search stock entries..."
                }
            });
        });
    </script>
@endpush
