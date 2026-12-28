@extends('layouts.app')

@section('title', 'Roles & Access — Fateh Jang Honda')
@section('page-title', 'Roles & Access')
@section('page-subtitle', 'Manage showroom staff roles and access status')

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
    </style>
@endpush

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show py-2 px-3 small d-flex align-items-center gap-2 rounded-3 border-0 shadow-sm mb-3" role="alert">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close btn-sm ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Filter & Action Toolbar -->
    <div class="vip-card p-3 mb-3">
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
            <form action="{{ route('roles.index') }}" method="GET" class="d-flex align-items-center gap-2">
                <label for="status" class="fw-semibold text-muted mb-0 text-nowrap" style="font-size: 0.75rem;">STATUS:</label>
                <select id="status" name="status" class="form-select form-select-sm bg-light" style="min-width: 150px;" onchange="this.form.submit()">
                    <option value="all" @selected($status === 'all')>All Status</option>
                    <option value="active" @selected($status === 'active')>Active</option>
                    <option value="inactive" @selected($status === 'inactive')>Inactive</option>
                </select>
                @if ($status !== 'all')
                    <a href="{{ route('roles.index') }}" class="btn btn-light btn-sm border rounded-2" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </form>

            <a href="{{ route('roles.create') }}" class="btn btn-honda btn-sm rounded-2 px-3 fw-semibold align-self-start align-self-sm-auto">
                <i class="bi bi-plus-circle me-1"></i> Add Role
            </a>
        </div>
    </div>

    <!-- Roles DataTable Card -->
    <div class="vip-card p-3">
        <div class="table-responsive">
            <table id="rolesTable" class="table table-hover align-middle w-100 mb-0">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Role Name</th>
                        <th>Slug</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th class="text-end" style="width: 110px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($roles as $role)
                        <tr>
                            <td class="fw-semibold">{{ $loop->iteration }}</td>
                            <td class="fw-semibold text-dark">{{ $role->name }}</td>
                            <td>
                                <code class="bg-light px-2 py-1 rounded text-dark" style="font-size: 0.74rem;">{{ $role->slug }}</code>
                            </td>
                            <td>
                                @if ($role->is_active)
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill">Active</span>
                                @else
                                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill">Inactive</span>
                                @endif
                            </td>
                            <td class="text-muted">{{ $role->created_at?->format('d M Y') }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('roles.edit', $role) }}" class="btn btn-sm btn-light border rounded-2 py-1 px-2" title="Edit Role">
                                    <i class="bi bi-pencil-square text-primary"></i>
                                </a>
                                <form action="{{ route('roles.destroy', $role) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this role?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border rounded-2 py-1 px-2" title="Delete Role">
                                        <i class="bi bi-trash3 text-danger"></i>
                                    </button>
                                </form>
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
            $('#rolesTable').DataTable({
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50],
                order: [],
                columnDefs: [
                    { orderable: false, targets: [5] }
                ],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search roles..."
                }
            });
        });
    </script>
@endpush
