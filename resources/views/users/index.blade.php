@extends('layouts.app')

@section('title', 'Users & Staff — Fateh Jang Honda')
@section('page-title', 'Users & Staff')
@section('page-subtitle', 'Manage showroom users, assigned roles, and account status')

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
    </style>
@endpush

@section('content')
    <!-- Mobile-First Filter & Action Toolbar -->
    <div class="vip-card p-2 p-sm-3 mb-3">
        <form action="{{ route('users.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-6 col-md-auto">
                <label for="role_id" class="form-label mb-1 fw-semibold text-muted" style="font-size: 0.68rem;">ROLE</label>
                <select id="role_id" name="role_id" class="form-select form-select-sm bg-light" onchange="this.form.submit()">
                    <option value="all" @selected($roleId === 'all')>All Roles</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}" @selected((string) $roleId === (string) $role->id)>{{ $role->name }}</option>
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

            @if ($roleId !== 'all' || $status !== 'all')
                <div class="col-12 col-md-auto">
                    <a href="{{ route('users.index') }}" class="btn btn-light btn-sm border rounded-2 w-100" title="Reset Filters">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                    </a>
                </div>
            @endif

            @can('users.create')
                <div class="col-12 col-md-auto ms-md-auto">
                    <a href="{{ route('users.create') }}" class="btn btn-honda btn-sm rounded-2 px-3 fw-semibold w-100">
                        <i class="bi bi-person-plus me-1"></i> Add User
                    </a>
                </div>
            @endcan
        </form>
    </div>

    <!-- Users DataTable Card -->
    <div class="vip-card p-2 p-sm-3">
        <div class="table-responsive">
            <table id="usersTable" class="table table-hover align-middle w-100 mb-0 text-nowrap">
            <thead>
                <tr>
                    <th data-priority="1">#</th>
                    <th data-priority="1">Name</th>
                    <th data-priority="4">Email</th>
                    <th data-priority="5">Phone</th>
                    <th data-priority="3">Role</th>
                    <th data-priority="3">Status</th>
                    <th data-priority="2" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td class="fw-semibold">{{ $loop->iteration }}</td>
                        <td class="fw-semibold text-dark">{{ $user->name }}</td>
                        <td class="text-muted">{{ $user->email }}</td>
                        <td class="text-muted">{{ $user->phone ?: '—' }}</td>
                        <td>
                            @if ($user->role)
                                <span class="badge bg-dark bg-opacity-10 text-dark rounded-pill px-2 py-1">{{ $user->role->name }}</span>
                            @else
                                <span class="text-muted">Unassigned</span>
                            @endif
                        </td>
                        <td>
                            @if ($user->is_active)
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill">Active</span>
                            @else
                                <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            @can('users.edit')
                                <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-light border rounded-2 py-1 px-2" title="Edit User">
                                    <i class="bi bi-pencil-square text-primary"></i>
                                </a>
                            @endcan
                            @can('users.delete')
                                <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this user?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border rounded-2 py-1 px-2" title="Delete User">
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
            $('#usersTable').DataTable({
                autoWidth: false,
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50],
                order: [],
                columnDefs: [
                    { orderable: false, targets: [6] }
                ],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search users..."
                }
            });
        });
    </script>
@endpush
