@extends('layouts.app')

@section('title', 'Change Password — Fateh Jang Honda')
@section('page-title', 'Change Password')
@section('page-subtitle', 'Update your showroom account password securely')

@section('content')
    <div class="vip-card p-3 p-md-4 w-100">
        <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-3">
            <h2 class="h6 fw-bold mb-0"><i class="bi bi-shield-lock text-honda me-1"></i>Update Password</h2>
            <a href="{{ url()->previous() }}" class="btn btn-light btn-sm border rounded-2">
                <i class="bi bi-arrow-left me-1"></i>Back
            </a>
        </div>

        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <label for="current_password" class="form-label small fw-semibold">Current Password <span class="text-danger">*</span></label>
                    <div class="input-group input-group-sm">
                        <input
                            type="password"
                            id="current_password"
                            name="current_password"
                            class="form-control @error('current_password') is-invalid @enderror"
                            placeholder="Enter current password"
                            required
                        >
                        <button class="btn btn-outline-secondary toggle-pw" type="button" data-target="current_password" aria-label="Toggle current password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('current_password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-4">
                    <label for="password" class="form-label small fw-semibold">New Password <span class="text-danger">*</span></label>
                    <div class="input-group input-group-sm">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="e.g. Honda@123"
                            required
                        >
                        <button class="btn btn-outline-secondary toggle-pw" type="button" data-target="password" aria-label="Toggle new password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    <div class="d-flex flex-wrap gap-2 mt-1" style="font-size: 0.72rem;">
                        <span class="text-muted" id="rule-len"><i class="bi bi-circle me-1"></i>Min 6</span>
                        <span class="text-muted" id="rule-upper"><i class="bi bi-circle me-1"></i>1 Capital</span>
                        <span class="text-muted" id="rule-num"><i class="bi bi-circle me-1"></i>1 Number</span>
                        <span class="text-muted" id="rule-spec"><i class="bi bi-circle me-1"></i>1 Special</span>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <label for="password_confirmation" class="form-label small fw-semibold">Confirm New Password <span class="text-danger">*</span></label>
                    <div class="input-group input-group-sm">
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Re-enter new password"
                            required
                        >
                        <button class="btn btn-outline-secondary toggle-pw" type="button" data-target="password_confirmation" aria-label="Toggle confirm password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <button type="submit" class="btn btn-honda btn-sm rounded-2 px-4 fw-semibold">
                    <i class="bi bi-check-lg me-1"></i>Update Password
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.toggle-pw').forEach(btn => {
        btn.addEventListener('click', function () {
            const input = document.getElementById(this.dataset.target);
            const icon = this.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });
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

    document.getElementById('password')?.addEventListener('input', function () {
        const v = this.value;
        setRule('rule-len', v.length >= 6);
        setRule('rule-upper', /[A-Z]/.test(v));
        setRule('rule-num', /\d/.test(v));
        setRule('rule-spec', /[^A-Za-z0-9]/.test(v));
    });
</script>
@endpush
