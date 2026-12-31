@extends('layouts.app')

@section('title', 'Bike Stock — Fateh Jang Honda')
@section('page-title', 'Showroom Bike Stock')
@section('page-subtitle', 'Live motorcycle stock by model (auto-deducted on Bike Sales)')

@section('page-actions')
    @can('bike-stock.create')
        <a href="{{ route('bike-stock.create') }}" class="btn btn-honda btn-sm rounded-2 px-3 py-1 fw-semibold" style="font-size: 0.78rem;">
            <i class="bi bi-plus-circle me-1"></i> Add Bike Stock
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
    <!-- Live Stock Summary by Bike Model -->
    <div class="vip-card p-3 mb-3">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
            <div>
                <h3 class="h6 fw-bold mb-0">Available Bikes in Showroom</h3>
                <small class="text-muted" style="font-size: 0.74rem;">Automatically decrements when a bike is sold</small>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <!-- <span class="badge bg-dark text-white rounded-pill px-3 py-1" style="font-size: 0.75rem;">
                    Total in Stock: {{ $totalUnits }} {{ $totalUnits === 1 ? 'Bike' : 'Bikes' }}
                </span> -->
                @can('bike-stock.create')
                    <a href="{{ route('bike-stock.create') }}" class="btn btn-honda btn-sm rounded-2 px-3 py-1 fw-semibold" style="font-size: 0.78rem;">
                        <i class="bi bi-plus-circle me-1"></i> Add Bike Stock
                    </a>
                @endcan
            </div>
        </div>

        <div class="row g-2">
            @forelse ($bikeModels as $model)
                @php
                    $qty = (int) $model->stock_qty;
                    $badgeClass = $qty < 0
                        ? 'bg-danger bg-opacity-10 text-danger'
                        : ($qty === 0 ? 'bg-secondary bg-opacity-10 text-secondary' : 'bg-success bg-opacity-10 text-success');
                @endphp
                <div class="col-6 col-sm-4 col-md-3 col-xl-2">
                    <div class="border rounded-3 p-2 h-100 bg-light bg-opacity-50 d-flex flex-column justify-content-between">
                        <div class="d-flex align-items-center justify-content-between gap-1 mb-1">
                            <span class="fw-bold text-dark text-truncate" style="font-size: 0.78rem;">{{ $model->name }}</span>
                            @if ($model->image_url)
                                <img src="{{ $model->image_url }}" alt="" style="width: 24px; height: 18px; object-fit: contain; flex-shrink: 0;">
                            @endif
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-1">
                            <small class="text-muted" style="font-size: 0.68rem;">PKR {{ number_format((float) $model->price, 0) }}</small>
                            <span class="badge {{ $badgeClass }} rounded-pill px-2 py-0" style="font-size: 0.68rem;">
                                {{ $qty }} {{ abs($qty) === 1 ? 'Unit' : 'Units' }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-muted small">No active bike models found.</div>
            @endforelse
        </div>
    </div>

    <!-- Stock Allocation History -->
    <div class="vip-card p-2 p-sm-3">
        <div class="d-flex align-items-center justify-content-between mb-2">
            <h3 class="h6 fw-bold mb-0">Bike Stock-In History</h3>
        </div>
        <div class="table-responsive">
            <table id="bikeStockTable" class="table table-hover align-middle w-100 mb-0 text-nowrap">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Bike Model</th>
                        <th>Qty Added</th>
                        <th>Purchase Rate</th>
                        <th>GST</th>
                        <th>Sale Rate</th>
                        <th>Current Stock</th>
                        <th>Remarks</th>
                        @can('bike-stock.delete')
                            <th class="text-end">Action</th>
                        @endcan
                    </tr>
                </thead>
                <tbody>
                    @foreach ($entries as $entry)
                        <tr>
                            <td class="fw-semibold">{{ $loop->iteration }}</td>
                            <td class="text-muted">{{ $entry->allocation_date?->format('d M Y') }}</td>
                            <td class="fw-semibold text-dark">{{ $entry->bikeModel?->name ?? '—' }}</td>
                            <td>
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1">
                                    +{{ $entry->quantity }}
                                </span>
                            </td>
                            <td>PKR {{ number_format((float) $entry->purchase_price, 0) }}</td>
                            <td class="text-muted">
                                {{ rtrim(rtrim(number_format((float) $entry->gst_percentage, 2), '0'), '.') }}%
                                <small class="d-block">(PKR {{ number_format((float) $entry->gst_amount, 2) }})</small>
                            </td>
                            <td class="fw-bold text-danger">PKR {{ number_format((float) $entry->sale_price, 0) }}</td>
                            <td>
                                <span class="badge bg-dark bg-opacity-10 text-dark rounded-pill px-2 py-1">
                                    {{ $entry->bikeModel?->stock_qty ?? 0 }} Units
                                </span>
                            </td>
                            <td class="text-muted">{{ $entry->remarks ?: '—' }}</td>
                            @can('bike-stock.delete')
                                <td class="text-end">
                                    <form action="{{ route('bike-stock.destroy', $entry) }}" method="POST" class="d-inline" data-confirm="Delete this bike stock entry and revert quantity?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border rounded-2 py-1 px-2" title="Delete Entry">
                                            <i class="bi bi-trash3 text-danger"></i>
                                        </button>
                                    </form>
                                </td>
                            @endcan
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
            $('#bikeStockTable').DataTable({
                autoWidth: false,
                pageLength: 10,
                lengthMenu: [10, 25, 50],
                order: [],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search bike model..."
                }
            });
        });
    </script>
@endpush
