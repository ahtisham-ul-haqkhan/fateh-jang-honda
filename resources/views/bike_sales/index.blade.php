@extends('layouts.app')

@section('title', 'Bike Sales — Fateh Jang Honda')
@section('page-title', 'Bike Sales')
@section('page-subtitle', 'Record motorcycle deliveries with auto & manual diary invoice numbers')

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
    <div class="vip-card p-2 p-sm-3 mb-3">
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
            <div class="small text-muted">
                Every Bike Sale automatically posts a <strong>Debit</strong> entry to the customer's Khata.
            </div>
            @can('bike-sales.create')
                <a href="{{ route('bike-sales.create') }}" class="btn btn-honda btn-sm rounded-2 px-3 fw-semibold">
                    <i class="bi bi-plus-circle me-1"></i> New Bike Sale
                </a>
            @endcan
        </div>
    </div>

    <div class="vip-card p-2 p-sm-3">
        <div class="table-responsive">
            <table id="bikeSalesTable" class="table table-hover align-middle w-100 mb-0 text-nowrap">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Sales #</th>
                    <th>Diary / Manual #</th>
                    <th>Customer</th>
                    <th>Bike Model</th>
                    <th>Sale Amount</th>
                    <th>Sale Date</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sales as $sale)
                    <tr>
                        <td class="fw-semibold">{{ $loop->iteration }}</td>
                        <td>
                            <code class="bg-light px-2 py-1 rounded text-dark fw-semibold" style="font-size: 0.74rem;">{{ $sale->sales_number }}</code>
                        </td>
                        <td>
                            @if ($sale->manual_invoice_no)
                                <span class="badge bg-secondary bg-opacity-10 text-dark border">{{ $sale->manual_invoice_no }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            @if ($sale->customer)
                                <a href="{{ route('customer-ledger.show', $sale->customer) }}" class="fw-semibold text-decoration-none text-dark hover-honda">
                                    {{ $sale->customer->name }}
                                </a>
                                <div class="text-muted" style="font-size: 0.7rem;">{{ $sale->customer->phone }}</div>
                            @else
                                —
                            @endif
                        </td>
                        <td>
                            @if ($sale->bikeModel)
                                <div class="d-inline-flex align-items-center gap-2">
                                    @if ($sale->bikeModel->image_url)
                                        <img src="{{ $sale->bikeModel->image_url }}" alt="" class="rounded border bg-light" style="width: 28px; height: 22px; object-fit: contain; padding: 1px;">
                                    @endif
                                    <span class="fw-semibold">{{ $sale->bikeModel->name }}</span>
                                </div>
                            @else
                                —
                            @endif
                        </td>
                        <td class="fw-bold text-danger">PKR {{ number_format((float) $sale->sale_amount, 0) }}</td>
                        <td class="text-muted">{{ $sale->sale_date?->format('d M Y') }}</td>
                        <td class="text-end text-nowrap">
                            @if ($sale->customer)
                                @can('customer-ledger.view')
                                    <a href="{{ route('customer-ledger.show', $sale->customer) }}" class="btn btn-sm btn-light border rounded-2 py-1 px-2" title="Open Customer Khata">
                                        <i class="bi bi-journal-text text-primary"></i>
                                    </a>
                                @endcan
                            @endif
                            @can('bike-sales.delete')
                                <form action="{{ route('bike-sales.destroy', $sale) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this bike sale and its ledger entry?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border rounded-2 py-1 px-2" title="Delete Sale">
                                        <i class="bi bi-trash3 text-danger"></i>
                                    </button>
                                </form>
                            @endcan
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
            $('#bikeSalesTable').DataTable({
                autoWidth: false,
                pageLength: 10,
                lengthMenu: [10, 25, 50],
                order: [],
                columnDefs: [{ orderable: false, targets: [7] }],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search sales # or customer..."
                }
            });
        });
    </script>
@endpush
