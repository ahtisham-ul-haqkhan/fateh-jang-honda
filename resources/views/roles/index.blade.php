@extends('layouts.app')

@section('title', 'Roles & Access — Fateh Jang Honda')
@section('page-title', 'Roles & Access')
@section('page-subtitle', 'Manage showroom staff roles, status filters, and soft-deleted records')

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show py-2 px-3 small d-flex align-items-center gap-2 rounded-3 border-0 shadow-sm mb-3" role="alert">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close btn-sm ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Compact Top Bar + Summary Pills -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-3">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="{{ route('roles.index') }}" class="btn btn-sm {{ $trashed === 'active' && $status === 'all' ? 'btn-dark' : 'btn-light border' }} rounded-pill px-3" style="font-size: 0.75rem;">
                Total <span class="badge bg-secondary ms-1">{{ $counts['total'] }}</span>
            </a>
            <a href="{{ route('roles.index', ['status' => 'active']) }}" class="btn btn-sm {{ $status === 'active' ? 'btn-success' : 'btn-light border' }} rounded-pill px-3" style="font-size: 0.75rem;">
                Active <span class="badge bg-success bg-opacity-25 text-dark ms-1">{{ $counts['active'] }}</span>
            </a>
            <a href="{{ route('roles.index', ['status' => 'inactive']) }}" class="btn btn-sm {{ $status === 'inactive' ? 'btn-warning' : 'btn-light border' }} rounded-pill px-3" style="font-size: 0.75rem;">
                Inactive <span class="badge bg-warning bg-opacity-25 text-dark ms-1">{{ $counts['inactive'] }}</span>
            </a>
            <a href="{{ route('roles.index', ['trashed' => 'only']) }}" class="btn btn-sm {{ $trashed === 'only' ? 'btn-danger' : 'btn-light border' }} rounded-pill px-3" style="font-size: 0.75rem;">
                <i class="bi bi-trash3 me-1"></i>Trash <span class="badge bg-danger bg-opacity-25 text-dark ms-1">{{ $counts['trashed'] }}</span>
            </a>
        </div>

        <a href="{{ route('roles.create') }}" class="btn btn-honda btn-sm rounded-2 px-3 fw-semibold align-self-start align-self-md-auto">
            <i class="bi bi-plus-circle me-1"></i> Add Role
        </a>
    </div>

    <!-- Filter Card -->
    <div class="vip-card p-3 mb-3">
        <form action="{{ route('roles.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-5">
                <label for="search" class="form-label mb-1 fw-semibold text-muted" style="font-size: 0.72rem;">SEARCH ROLE</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        class="form-control bg-light border-start-0"
                        placeholder="Search by name, slug, or description..."
                    >
                </div>
            </div>

            <div class="col-6 col-md-2">
                <label for="status" class="form-label mb-1 fw-semibold text-muted" style="font-size: 0.72rem;">STATUS</label>
                <select id="status" name="status" class="form-select form-select-sm bg-light">
                    <option value="all" @selected($status === 'all')>All Status</option>
                    <option value="active" @selected($status === 'active')>Active</option>
                    <option value="inactive" @selected($status === 'inactive')>Inactive</option>
                </select>
            </div>

            <div class="col-6 col-md-3">
                <label for="trashed" class="form-label mb-1 fw-semibold text-muted" style="font-size: 0.72rem;">RECORDS</label>
                <select id="trashed" name="trashed" class="form-select form-select-sm bg-light">
                    <option value="active" @selected($trashed === 'active')>Active Records Only</option>
                    <option value="with" @selected($trashed === 'with')>Include Soft Deleted</option>
                    <option value="only" @selected($trashed === 'only')>Trash Only</option>
                </select>
            </div>

            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-dark btn-sm flex-grow-1 rounded-2">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
                @if ($search !== '' || $status !== 'all' || $trashed !== 'active')
                    <a href="{{ route('roles.index') }}" class="btn btn-light btn-sm border rounded-2" title="Reset Filters">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Roles Table Card -->
    <div class="vip-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Role Name</th>
                        <th class="d-none d-md-table-cell">Slug</th>
                        <th class="d-none d-lg-table-cell">Description</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($roles as $role)
                        <tr class="{{ $role->trashed() ? 'table-light text-muted' : '' }}">
                            <td class="fw-semibold">{{ $roles->firstItem() + $loop->index }}</td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $role->name }}</div>
                                <small class="text-muted d-md-none"><code>{{ $role->slug }}</code></small>
                            </td>
                            <td class="d-none d-md-table-cell">
                                <code class="bg-light px-2 py-1 rounded text-dark" style="font-size: 0.74rem;">{{ $role->slug }}</code>
                            </td>
                            <td class="d-none d-lg-table-cell text-muted" style="max-width: 300px;">
                                {{ \Illuminate\Support\Str::limit($role->description ?: '—', 70) }}
                            </td>
                            <td>
                                @if ($role->trashed())
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill">Deleted</span>
                                @elseif ($role->is_active)
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill">Active</span>
                                @else
                                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill">Inactive</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                @if ($role->trashed())
                                    <form action="{{ route('roles.restore', $role->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-success rounded-2 py-1 px-2" title="Restore Role">
                                            <i class="bi bi-arrow-clockwise"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('roles.force-delete', $role->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Permanently delete this role?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-2 py-1 px-2" title="Delete Permanently">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('roles.edit', $role) }}" class="btn btn-sm btn-light border rounded-2 py-1 px-2" title="Edit Role">
                                        <i class="bi bi-pencil-square text-primary"></i>
                                    </a>
                                    <form action="{{ route('roles.destroy', $role) }}" method="POST" class="d-inline" onsubmit="return confirm('Move this role to trash?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border rounded-2 py-1 px-2" title="Move to Trash">
                                            <i class="bi bi-trash3 text-danger"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                                No roles found matching your filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($roles->hasPages())
            <div class="p-3 border-top d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2">
                <small class="text-muted">
                    Showing {{ $roles->firstItem() }} to {{ $roles->lastItem() }} of {{ $roles->total() }} roles
                </small>
                <div>
                    {{ $roles->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
@endsection
