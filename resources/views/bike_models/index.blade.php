@extends('layouts.app')

@section('title', 'Bike Models — Fateh Jang Honda')
@section('page-title', 'Bike Models')
@section('page-subtitle', 'Manage Honda motorcycle models, prices, and showroom images')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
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
        table.dataTable.dtr-inline.collapsed > tbody > tr > td.dtr-control:before,
        table.dataTable.dtr-inline.collapsed > tbody > tr > th.dtr-control:before {
            background-color: var(--honda-red);
            border-color: var(--honda-red);
        }
        .bike-thumb {
            width: 52px;
            height: 40px;
            object-fit: contain;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 0.45rem;
            padding: 2px;
        }
    </style>
@endpush

@section('content')
    <!-- Mobile-First Filter & Action Toolbar -->
    <div class="vip-card p-2 p-sm-3 mb-3">
        <form action="{{ route('bike-models.index') }}" method="GET" class="row g-2 align-items-end">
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
                    <a href="{{ route('bike-models.index') }}" class="btn btn-light btn-sm border rounded-2 w-100" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                    </a>
                </div>
            @endif

            @can('bike-models.create')
                <div class="col-12 col-md-auto ms-md-auto">
                    <a href="{{ route('bike-models.create') }}" class="btn btn-honda btn-sm rounded-2 px-3 fw-semibold w-100">
                        <i class="bi bi-plus-circle me-1"></i> Add Bike Model
                    </a>
                </div>
            @endcan
        </form>
    </div>

    <!-- Bike Models DataTable Card -->
    <div class="vip-card p-2 p-sm-3">
        <div class="table-responsive">
            <table id="bikeModelsTable" class="table table-hover align-middle w-100 mb-0 text-nowrap">
            <thead>
                <tr>
                    <th data-priority="1">#</th>
                    <th data-priority="1">Image</th>
                    <th data-priority="1">Model Name</th>
                    <th data-priority="3">Engine</th>
                    <th data-priority="3">Price (PKR)</th>
                    <th data-priority="5">Colors</th>
                    <th data-priority="4">Status</th>
                    <th data-priority="2" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($bikeModels as $bike)
                    <tr>
                        <td class="fw-semibold">{{ $loop->iteration }}</td>
                        <td>
                            @if ($bike->image_url)
                                <img src="{{ $bike->image_url }}" alt="{{ $bike->name }}" class="bike-thumb">
                            @else
                                <span class="bike-thumb d-inline-flex align-items-center justify-content-center text-muted">
                                    <i class="bi bi-bicycle"></i>
                                </span>
                            @endif
                        </td>
                        <td class="fw-semibold text-dark">{{ $bike->name }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $bike->engine_cc ?: '—' }}</span></td>
                        <td class="fw-semibold text-dark">PKR {{ number_format((float) $bike->price, 0) }}</td>
                        <td class="text-muted">{{ $bike->colors ?: '—' }}</td>
                        <td>
                            @if ($bike->is_active)
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill">Active</span>
                            @else
                                <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            @can('bike-models.edit')
                                <a href="{{ route('bike-models.edit', $bike) }}" class="btn btn-sm btn-light border rounded-2 py-1 px-2" title="Edit Bike Model">
                                    <i class="bi bi-pencil-square text-primary"></i>
                                </a>
                            @endcan
                            @can('bike-models.delete')
                                <form action="{{ route('bike-models.destroy', $bike) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this bike model?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border rounded-2 py-1 px-2" title="Delete Bike Model">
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
            $('#bikeModelsTable').DataTable({
                autoWidth: false,
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50],
                order: [],
                columnDefs: [
                    { orderable: false, targets: [1, 7] }
                ],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search bike models..."
                }
            });
        });
    </script>
@endpush
