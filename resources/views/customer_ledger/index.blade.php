@extends('layouts.app')

@section('title', 'Customer Khata — Fateh Jang Honda')
@section('page-title', 'Customer Khata (Debit / Credit)')
@section('page-subtitle', 'Track all-time customer advances, bike sales, payments, and refunds')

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
    <div class="vip-card p-2 p-sm-3">
        <div class="table-responsive">
            <table id="ledgerIndexTable" class="table table-hover align-middle w-100 mb-0 text-nowrap">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Total Received (Credit)</th>
                    <th>Total Billed / Refund (Debit)</th>
                    <th>Current Balance</th>
                    <th class="text-end">Khata</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($customers as $customer)
                    @php
                        $net = (float) $customer->net_balance;
                    @endphp
                    <tr>
                        <td class="fw-semibold">{{ $loop->iteration }}</td>
                        <td class="fw-semibold text-dark">{{ $customer->name }}</td>
                        <td class="text-muted">{{ $customer->phone }}</td>
                        <td class="fw-semibold text-success">PKR {{ number_format((float) $customer->credit_sum, 0) }}</td>
                        <td class="fw-semibold text-danger">PKR {{ number_format((float) $customer->debit_sum, 0) }}</td>
                        <td>
                            @if ($net > 0)
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1">
                                    Advance: PKR {{ number_format($net, 0) }}
                                </span>
                            @elseif ($net < 0)
                                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1">
                                    Udhar: PKR {{ number_format(abs($net), 0) }}
                                </span>
                            @else
                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-2 py-1">
                                    Settled (0)
                                </span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('customer-ledger.show', $customer) }}" class="btn btn-honda btn-sm rounded-2 px-3 py-1 fw-semibold" style="font-size: 0.74rem;">
                                <i class="bi bi-journal-text me-1"></i> Open Khata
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
            $('#ledgerIndexTable').DataTable({
                autoWidth: false,
                pageLength: 10,
                lengthMenu: [10, 25, 50],
                order: [],
                columnDefs: [{ orderable: false, targets: [6] }],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search customer..."
                }
            });
        });
    </script>
@endpush
