@extends('layouts.app')

@section('title', 'Parts Catalog — Fateh Jang Honda')
@section('page-title', 'Parts Catalog')
@section('page-subtitle', 'Model-wise Honda genuine spare parts and part numbers for inventory')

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
        <form action="{{ route('spare-parts.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-6 col-md-auto">
                <label for="bike_model_id" class="form-label mb-1 fw-semibold text-muted" style="font-size: 0.68rem;">BIKE MODEL</label>
                <select id="bike_model_id" name="bike_model_id" class="form-select form-select-sm bg-light" onchange="this.form.submit()">
                    <option value="all" @selected($bikeModelId === 'all')>All Models</option>
                    @foreach ($bikeModels as $model)
                        <option value="{{ $model->id }}" @selected((string) $bikeModelId === (string) $model->id)>{{ $model->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-auto">
                <label for="status" class="form-label mb-1 fw-semibold text-muted" style="font-size: 0.68rem;">STATUS</label>
                <select id="status" name="status" class="form-select form-select-sm bg-light" onchange="this.form.submit()">
                    <option value="all" @selected($status === 'all')>All Status</option>
                    <option value="active" @selected($status === 'active')>Active</option>
                    <option value="inactive" @selected($status === 'inactive')>Inactive</option>
                </select>
            </div>

            @if ($bikeModelId !== 'all' || $status !== 'all')
                <div class="col-12 col-md-auto">
                    <a href="{{ route('spare-parts.index') }}" class="btn btn-light btn-sm border rounded-2 w-100" title="Reset Filters">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                    </a>
                </div>
            @endif

            @if (auth()->user()?->isSuperAdmin() || auth()->user()?->can('spare-parts.create'))
                <div class="col-12 col-md-auto ms-md-auto d-flex flex-wrap gap-2">
                    @if (auth()->user()?->isSuperAdmin())
                        <a href="{{ route('spare-parts.export-sql') }}" class="btn btn-dark btn-sm rounded-2 px-3 fw-semibold flex-grow-1 flex-md-grow-0">
                            <i class="bi bi-database-down me-1"></i> Export SQL
                        </a>
                    @endif
                    @can('spare-parts.create')
                        <a href="{{ route('spare-parts.create') }}" class="btn btn-honda btn-sm rounded-2 px-3 fw-semibold flex-grow-1 flex-md-grow-0">
                            <i class="bi bi-plus-circle me-1"></i> Add Part
                        </a>
                    @endcan
                </div>
            @endif
        </form>
    </div>

    <!-- Parts Catalog DataTable Card -->
    <div class="vip-card p-2 p-sm-3">
        <div class="table-responsive">
            <table id="sparePartsTable" class="table table-hover align-middle w-100 mb-0 text-nowrap">
            <thead>
                <tr>
                    <th data-priority="1">#</th>
                    <th data-priority="1">Part Number</th>
                    <th data-priority="1">Part Name</th>
                    <th data-priority="3">Bike Model</th>
                    <th data-priority="5">Category</th>
                    <th data-priority="4">Unit Price</th>
                    <th data-priority="4">Status</th>
                    <th data-priority="2" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($spareParts as $part)
                    <tr>
                        <td class="fw-semibold">{{ $loop->iteration }}</td>
                        <td>
                            <code class="bg-light px-2 py-1 rounded text-dark fw-semibold" style="font-size: 0.74rem;">{{ $part->part_number }}</code>
                        </td>
                        <td class="fw-semibold text-dark">{{ $part->name }}</td>
                        <td>
                            @if ($part->bikeModel)
                                <div class="d-inline-flex align-items-center gap-2">
                                    @if ($part->bikeModel->image_url)
                                        <img src="{{ $part->bikeModel->image_url }}" alt="{{ $part->bikeModel->name }}" class="rounded border bg-light" style="width: 28px; height: 22px; object-fit: contain; padding: 1px;">
                                    @endif
                                    <span class="badge bg-dark bg-opacity-10 text-dark rounded-pill px-2 py-1">
                                        {{ $part->bikeModel->name }}
                                    </span>
                                </div>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="text-muted">{{ $part->category ?: '—' }}</td>
                        <td class="fw-semibold text-dark">PKR {{ number_format((float) $part->unit_price, 0) }}</td>
                        <td>
                            @if ($part->is_active)
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill">Active</span>
                            @else
                                <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            @can('spare-parts.edit')
                                <a href="{{ route('spare-parts.edit', $part) }}" class="btn btn-sm btn-light border rounded-2 py-1 px-2" title="Edit Part">
                                    <i class="bi bi-pencil-square text-primary"></i>
                                </a>
                            @endcan
                            @can('spare-parts.delete')
                                <form action="{{ route('spare-parts.destroy', $part) }}" method="POST" class="d-inline" data-confirm="Delete this spare part?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border rounded-2 py-1 px-2" title="Delete Part">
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
            $('#sparePartsTable').DataTable({
                autoWidth: false,
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                order: [],
                columnDefs: [
                    { orderable: false, targets: [7] }
                ],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search part # or name..."
                }
            });
        });
    </script>
@endpush
