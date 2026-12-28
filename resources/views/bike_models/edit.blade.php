@extends('layouts.app')

@section('title', 'Edit Bike Model — Fateh Jang Honda')
@section('page-title', 'Edit Bike Model')
@section('page-subtitle', 'Update Honda motorcycle details, price, or image')

@section('content')
    <div class="vip-card p-3 p-md-4 w-100">
        <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-3">
            <h2 class="h6 fw-bold mb-0">Edit Bike Model: {{ $bikeModel->name }}</h2>
            <a href="{{ route('bike-models.index') }}" class="btn btn-light btn-sm border rounded-2">
                <i class="bi bi-arrow-left me-1"></i>Back
            </a>
        </div>

        <form action="{{ route('bike-models.update', $bikeModel) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="name" class="form-label small fw-semibold">Model Name <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $bikeModel->name) }}"
                        class="form-control form-control-sm @error('name') is-invalid @enderror"
                        required
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-3">
                    <label for="engine_cc" class="form-label small fw-semibold">Engine / Type</label>
                    <input
                        type="text"
                        id="engine_cc"
                        name="engine_cc"
                        value="{{ old('engine_cc', $bikeModel->engine_cc) }}"
                        class="form-control form-control-sm @error('engine_cc') is-invalid @enderror"
                    >
                    @error('engine_cc')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-3">
                    <label for="price" class="form-label small fw-semibold">Price (PKR) <span class="text-danger">*</span></label>
                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        id="price"
                        name="price"
                        value="{{ old('price', $bikeModel->price) }}"
                        class="form-control form-control-sm @error('price') is-invalid @enderror"
                        required
                    >
                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="colors" class="form-label small fw-semibold">Available Colors</label>
                    <input
                        type="text"
                        id="colors"
                        name="colors"
                        value="{{ old('colors', $bikeModel->colors) }}"
                        class="form-control form-control-sm @error('colors') is-invalid @enderror"
                    >
                    @error('colors')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="image" class="form-label small fw-semibold">Replace Image (JPG, PNG, WEBP)</label>
                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept=".jpg,.jpeg,.png,.webp"
                        class="form-control form-control-sm @error('image') is-invalid @enderror"
                    >
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                @if ($bikeModel->image_url)
                    <div class="col-12" id="previewBox">
                        <label class="form-label small fw-semibold d-block text-muted">Current / Preview Image</label>
                        <img id="imagePreview" src="{{ $bikeModel->image_url }}" alt="{{ $bikeModel->name }}" class="border rounded-3 p-1 bg-light" style="max-height: 110px; object-fit: contain;">
                    </div>
                @else
                    <div class="col-12 d-none" id="previewBox">
                        <img id="imagePreview" src="#" alt="Preview" class="border rounded-3 p-1 bg-light" style="max-height: 110px; object-fit: contain;">
                    </div>
                @endif

                <div class="col-12">
                    <div class="form-check form-switch">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            role="switch"
                            id="is_active"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', $bikeModel->is_active))
                        >
                        <label class="form-check-label small fw-semibold" for="is_active">Active Model</label>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('bike-models.index') }}" class="btn btn-light btn-sm border rounded-2 px-3">Cancel</a>
                <button type="submit" class="btn btn-honda btn-sm rounded-2 px-4 fw-semibold">
                    <i class="bi bi-check-lg me-1"></i>Update Bike Model
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('image')?.addEventListener('change', function (e) {
        const file = e.target.files?.[0];
        const box = document.getElementById('previewBox');
        const img = document.getElementById('imagePreview');
        if (file && box && img) {
            img.src = URL.createObjectURL(file);
            box.classList.remove('d-none');
        }
    });
</script>
@endpush
