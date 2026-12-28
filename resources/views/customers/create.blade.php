@extends('layouts.app')

@section('title', 'Add Customer — Fateh Jang Honda')
@section('page-title', 'Add Customer')
@section('page-subtitle', 'Register a new showroom customer for sales and service')

@section('content')
    <div class="vip-card p-3 p-md-4 w-100">
        <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-3">
            <h2 class="h6 fw-bold mb-0">New Customer</h2>
            <a href="{{ route('customers.index') }}" class="btn btn-light btn-sm border rounded-2">
                <i class="bi bi-arrow-left me-1"></i>Back
            </a>
        </div>

        <form action="{{ route('customers.store') }}" method="POST">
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
                        placeholder="e.g. Hamza Tariq"
                        required
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="phone" class="form-label small fw-semibold">Phone Number <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        class="form-control form-control-sm @error('phone') is-invalid @enderror"
                        placeholder="e.g. 0300-5512890"
                        required
                    >
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="cnic" class="form-label small fw-semibold">CNIC <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        id="cnic"
                        name="cnic"
                        value="{{ old('cnic') }}"
                        class="form-control form-control-sm @error('cnic') is-invalid @enderror"
                        placeholder="e.g. 37102-4512890-1"
                        required
                    >
                    @error('cnic')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="email" class="form-label small fw-semibold">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control form-control-sm @error('email') is-invalid @enderror"
                        placeholder="e.g. customer@example.com"
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="address" class="form-label small fw-semibold">Address</label>
                    <input
                        type="text"
                        id="address"
                        name="address"
                        value="{{ old('address') }}"
                        class="form-control form-control-sm @error('address') is-invalid @enderror"
                        placeholder="e.g. Main Bazar, Fateh Jang"
                    >
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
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
                        <label class="form-check-label small fw-semibold" for="is_active">Active Customer</label>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('customers.index') }}" class="btn btn-light btn-sm border rounded-2 px-3">Cancel</a>
                <button type="submit" class="btn btn-honda btn-sm rounded-2 px-4 fw-semibold">
                    <i class="bi bi-check-lg me-1"></i>Save Customer
                </button>
            </div>
        </form>
    </div>
@endsection
