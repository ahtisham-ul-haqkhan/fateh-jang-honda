@extends('layouts.app')

@section('title', 'Create Role — Fateh Jang Honda')
@section('page-title', 'Create Role')
@section('page-subtitle', 'Add a new staff role for Fateh Jang Honda showroom')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-7">
            <div class="vip-card p-3 p-md-4">
                <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-3">
                    <h2 class="h6 fw-bold mb-0">New Showroom Role</h2>
                    <a href="{{ route('roles.index') }}" class="btn btn-light btn-sm border rounded-2">
                        <i class="bi bi-arrow-left me-1"></i>Back
                    </a>
                </div>

                <form action="{{ route('roles.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold">Role Name <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            class="form-control form-control-sm @error('name') is-invalid @enderror"
                            placeholder="e.g. Service Supervisor"
                            required
                        >
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="slug" class="form-label small fw-semibold">Slug <span class="text-muted fw-normal">(Optional — auto-generated if empty)</span></label>
                        <input
                            type="text"
                            id="slug"
                            name="slug"
                            value="{{ old('slug') }}"
                            class="form-control form-control-sm @error('slug') is-invalid @enderror"
                            placeholder="e.g. service-supervisor"
                        >
                        @error('slug')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label small fw-semibold">Description</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="3"
                            class="form-control form-control-sm @error('description') is-invalid @enderror"
                            placeholder="Short description of showroom responsibilities..."
                        >{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                role="switch"
                                id="is_active"
                                name="is_active"
                                value="1"
                                @checked(old('is_active', true))
                            >
                            <label class="form-check-label small fw-semibold" for="is_active">Active Role</label>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('roles.index') }}" class="btn btn-light btn-sm border rounded-2 px-3">Cancel</a>
                        <button type="submit" class="btn btn-honda btn-sm rounded-2 px-4 fw-semibold">
                            <i class="bi bi-check-lg me-1"></i>Save Role
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('name')?.addEventListener('input', function () {
        const slugInput = document.getElementById('slug');
        if (slugInput && !slugInput.dataset.touched) {
            slugInput.value = this.value
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
        }
    });
    document.getElementById('slug')?.addEventListener('input', function () {
        this.dataset.touched = 'true';
    });
</script>
@endpush
