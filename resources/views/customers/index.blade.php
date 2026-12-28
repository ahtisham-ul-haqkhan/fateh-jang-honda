@extends('layouts.app')

@section('title', 'Customers — Fateh Jang Honda')
@section('page-title', 'Customers')
@section('page-subtitle', 'Manage Fateh Jang Honda showroom customers and contact records')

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
        .page-link {
            color: #1E293B;
        }
        .dataTables_scrollBody {
            -webkit-overflow-scrolling: touch;
        }
    </style>
@endpush

@section('content')
    <!-- Mobile-First Filter & Action Toolbar -->
    <div class="vip-card p-2 p-sm-3 mb-3">
        <form action="{{ route('customers.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-sm-6 col-md-auto">
                <label for="status" class="form-label mb-1 fw-semibold text-muted" style="font-size: 0.68rem;">STATUS</label>
                <select id="status" name="status" class="form-select form-select-sm bg-light" onchange="this.form.submit()">
                    <option value="all" @selected($status === 'all')>All Status</option>
                    <option value="active" @selected($status === 'active')>Active</option>
                    <option value="inactive" @selected($status === 'inactive')>Inactive</option>
                </select>
            </div>

            @if ($status !== 'all')
                <div class="col-12 col-sm-6 col-md-auto">
                    <a href="{{ route('customers.index') }}" class="btn btn-light btn-sm border rounded-2 w-100" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                    </a>
                </div>
            @endif

            @can('customers.create')
                <div class="col-12 col-md-auto ms-md-auto">
                    <a href="{{ route('customers.create') }}" class="btn btn-honda btn-sm rounded-2 px-3 fw-semibold w-100">
                        <i class="bi bi-person-plus me-1"></i> Add Customer
                    </a>
                </div>
            @endcan
        </form>
    </div>

    <!-- Customers DataTable Card -->
    <div class="vip-card p-2 p-sm-3">
        <div class="table-responsive">
            <table id="customersTable" class="table table-hover align-middle w-100 mb-0 text-nowrap">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>CNIC</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($customers as $customer)
                    <tr>
                        <td class="fw-semibold">{{ $loop->iteration }}</td>
                        <td class="fw-semibold text-dark">{{ $customer->name }}</td>
                        <td>{{ $customer->phone }}</td>
                        <td class="text-muted">{{ $customer->cnic ?: '—' }}</td>
                        <td class="text-muted">{{ $customer->email ?: '—' }}</td>
                        <td class="text-muted">{{ $customer->address ?: '—' }}</td>
                        <td>
                            @if ($customer->is_active)
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill">Active</span>
                            @else
                                <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            @can('customers.edit')
                                <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-light border rounded-2 py-1 px-2" title="Edit Customer">
                                    <i class="bi bi-pencil-square text-primary"></i>
                                </a>
                            @endcan
                            @can('customers.delete')
                                <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this customer?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border rounded-2 py-1 px-2" title="Delete Customer">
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
            $('#customersTable').DataTable({
                autoWidth: false,
                pageLength: 10,
                lengthMenu: [10, 25, 50],
                order: [],
                columnDefs: [
                    { orderable: false, targets: [7] }
                ],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search customers..."
                }
            });
        });
    </script>
@endpush
