@extends('layouts.app')

@section('title', 'Create User — Fateh Jang Honda')
@section('page-title', 'Create User')
@section('page-subtitle', 'Add a new staff member and assign a showroom role')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">
    <style>
        .select2-container--bootstrap-5 .select2-selection {
            min-height: 31px;
            padding: 0.2rem 0.5rem;
            font-size: 0.875rem;
            border-radius: 0.25rem;
        }
        .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
            line-height: 1.5;
        }
        .pw-rule {
            font-size: 0.72rem;
            transition: color 0.15s ease;
        }
    </style>
@endpush

@section('content')
    <div class="vip-card p-3 p-md-4 w-100">
        <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-3">
            <h2 class="h6 fw-bold mb-0">New Showroom User</h2>
            <a href="{{ route('users.index') }}" class="btn btn-light btn-sm border rounded-2">
                <i class="bi bi-arrow-left me-1"></i>Back
            </a>
        </div>

        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="name" class="form-label small fw-semibold">Full Name <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        class="form-control form-control-sm @error('name') is-invalid @enderror"
                        placeholder="e.g. Muhammad Usman"
                        required
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="email" class="form-label small fw-semibold">Email Address <span class="text-danger">*</span></label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control form-control-sm @error('email') is-invalid @enderror"
                        placeholder="e.g. usman@fatehjanghonda.pk"
                        required
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="phone" class="form-label small fw-semibold">Phone Number</label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        class="form-control form-control-sm @error('phone') is-invalid @enderror"
                        placeholder="e.g. 0300-1234567"
                    >
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="role_id" class="form-label small fw-semibold">Assign Role <span class="text-danger">*</span></label>
                    <select
                        id="role_id"
                        name="role_id"
                        class="form-select form-select-sm select2-role @error('role_id') is-invalid @enderror"
                        required
                    >
                        <option value="">Select Role...</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}" @selected((string) old('role_id') === (string) $role->id)>
                                {{ $role->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('role_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="password" class="form-label small fw-semibold">Password <span class="text-danger">*</span></label>
                    <div class="input-group input-group-sm">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="e.g. Honda@123"
                            required
                        >
                        <button class="btn btn-outline-secondary toggle-pw" type="button" data-target="password" aria-label="Toggle password visibility">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    <div class="d-flex flex-wrap gap-2 mt-1">
                        <span class="pw-rule text-muted" id="rule-len"><i class="bi bi-circle me-1"></i>Min 6 chars</span>
                        <span class="pw-rule text-muted" id="rule-upper"><i class="bi bi-circle me-1"></i>1 Capital</span>
                        <span class="pw-rule text-muted" id="rule-num"><i class="bi bi-circle me-1"></i>1 Number</span>
                        <span class="pw-rule text-muted" id="rule-spec"><i class="bi bi-circle me-1"></i>1 Special</span>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <label for="password_confirmation" class="form-label small fw-semibold">Confirm Password <span class="text-danger">*</span></label>
                    <div class="input-group input-group-sm">
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Re-enter password"
                            required
                        >
                        <button class="btn btn-outline-secondary toggle-pw" type="button" data-target="password_confirmation" aria-label="Toggle confirm password visibility">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="col-12">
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
                        <label class="form-check-label small fw-semibold" for="is_active">Active Account</label>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('users.index') }}" class="btn btn-light btn-sm border rounded-2 px-3">Cancel</a>
                <button type="submit" class="btn btn-honda btn-sm rounded-2 px-4 fw-semibold">
                    <i class="bi bi-check-lg me-1"></i>Save User
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(function () {
            $('.select2-role').select2({
                theme: 'bootstrap-5',
                placeholder: 'Search & select role...',
                allowClear: true,
                width: '100%'
            });

            $('.toggle-pw').on('click', function () {
                const input = document.getElementById($(this).data('target'));
                const icon = $(this).find('i');
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.removeClass('bi-eye').addClass('bi-eye-slash');
                } else {
                    input.type = 'password';
                    icon.removeClass('bi-eye-slash').addClass('bi-eye');
                }
            });

            function setRule(id, ok) {
                const el = document.getElementById(id);
                if (!el) return;
                el.classList.toggle('text-success', ok);
                el.classList.toggle('text-muted', !ok);
                const icon = el.querySelector('i');
                if (icon) {
                    icon.className = ok ? 'bi bi-check-circle-fill me-1' : 'bi bi-circle me-1';
                }
            }

            $('#password').on('input', function () {
                const v = this.value;
                setRule('rule-len', v.length >= 6);
                setRule('rule-upper', /[A-Z]/.test(v));
                setRule('rule-num', /\d/.test(v));
                setRule('rule-spec', /[^A-Za-z0-9]/.test(v));
            });
        });
    </script>
@endpush
