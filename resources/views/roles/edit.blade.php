@extends('layouts.app')

@section('title', 'Edit Role — Fateh Jang Honda')
@section('page-title', 'Edit Role')
@section('page-subtitle', 'Update showroom role details and permissions')

@section('content')
    <div class="vip-card p-3 p-md-4 w-100">
        <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-3">
            <h2 class="h6 fw-bold mb-0">Edit Role: {{ $role->name }}</h2>
            <a href="{{ route('roles.index') }}" class="btn btn-light btn-sm border rounded-2">
                <i class="bi bi-arrow-left me-1"></i>Back
            </a>
        </div>

        <form action="{{ route('roles.update', $role) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-8">
                    <label for="name" class="form-label small fw-semibold">Role Name <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $role->name) }}"
                        class="form-control form-control-sm @error('name') is-invalid @enderror"
                        required
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-4 pb-1">
                    <div class="form-check form-switch">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            role="switch"
                            id="is_active"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', $role->is_active))
                        >
                        <label class="form-check-label small fw-semibold" for="is_active">Active Role</label>
                    </div>
                </div>
            </div>

            @if (auth()->user()?->isSuperAdmin() && $groupedPermissions->isNotEmpty())
                <div class="mt-4 pt-3 border-top">
                    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-3">
                        <div>
                            <h3 class="h6 fw-bold mb-0"><i class="bi bi-shield-lock text-honda me-1"></i>Module Permissions</h3>
                            <small class="text-muted">Only Super Admin can assign or update role permissions.</small>
                        </div>
                        <button type="button" class="btn btn-light btn-sm border rounded-2" id="toggleAllPerms">
                            <i class="bi bi-check2-all me-1"></i>Toggle All
                        </button>
                    </div>

                    @php
                        $selectedIds = old('permissions', $rolePermissionIds);
                    @endphp

                    <div class="row g-3">
                        @foreach ($groupedPermissions as $module => $perms)
                            <div class="col-12 col-md-6 col-xl-4">
                                <div class="border rounded-3 p-3 h-100 bg-light bg-opacity-50">
                                    <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-2">
                                        <span class="fw-bold small text-dark">{{ $module }}</span>
                                        <div class="form-check mb-0">
                                            <input class="form-check-input module-select-all" type="checkbox" id="mod_{{ \Illuminate\Support\Str::slug($module) }}" data-module="{{ \Illuminate\Support\Str::slug($module) }}">
                                            <label class="form-check-label text-muted" for="mod_{{ \Illuminate\Support\Str::slug($module) }}" style="font-size: 0.72rem;">All</label>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column gap-1">
                                        @foreach ($perms as $permission)
                                            <div class="form-check">
                                                <input
                                                    class="form-check-input perm-checkbox mod-item-{{ \Illuminate\Support\Str::slug($module) }}"
                                                    type="checkbox"
                                                    name="permissions[]"
                                                    value="{{ $permission->id }}"
                                                    id="perm_{{ $permission->id }}"
                                                    @checked(in_array($permission->id, $selectedIds))
                                                >
                                                <label class="form-check-label small" for="perm_{{ $permission->id }}">
                                                    {{ $permission->name }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('roles.index') }}" class="btn btn-light btn-sm border rounded-2 px-3">Cancel</a>
                <button type="submit" class="btn btn-honda btn-sm rounded-2 px-4 fw-semibold">
                    <i class="bi bi-check-lg me-1"></i>Update Role
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.module-select-all').forEach(toggle => {
        const mod = toggle.dataset.module;
        const items = document.querySelectorAll('.mod-item-' + mod);
        toggle.checked = items.length > 0 && Array.from(items).every(i => i.checked);

        toggle.addEventListener('change', function () {
            items.forEach(i => { i.checked = this.checked; });
        });
    });

    document.getElementById('toggleAllPerms')?.addEventListener('click', function () {
        const all = document.querySelectorAll('.perm-checkbox');
        const checkAll = !Array.from(all).every(i => i.checked);
        all.forEach(i => { i.checked = checkAll; });
        document.querySelectorAll('.module-select-all').forEach(t => { t.checked = checkAll; });
    });
</script>
@endpush
