@extends('layouts.app')

@section('title', 'Edit Spare Part — Fateh Jang Honda')
@section('page-title', 'Edit Spare Part')
@section('page-subtitle', 'Update spare part details, part number, or bike model')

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
    </style>
@endpush

@section('content')
    <div class="vip-card p-3 p-md-4 w-100">
        <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-3">
            <h2 class="h6 fw-bold mb-0">Edit Part: {{ $sparePart->name }}</h2>
            <a href="{{ route('spare-parts.index') }}" class="btn btn-light btn-sm border rounded-2">
                <i class="bi bi-arrow-left me-1"></i>Back
            </a>
        </div>

        <form action="{{ route('spare-parts.update', $sparePart) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="bike_model_id" class="form-label small fw-semibold">Bike Model <span class="text-danger">*</span></label>
                    <select
                        id="bike_model_id"
                        name="bike_model_id"
                        class="form-select form-select-sm select2-model @error('bike_model_id') is-invalid @enderror"
                        required
                    >
                        <option value="">Select Bike Model...</option>
                        @foreach ($bikeModels as $model)
                            <option value="{{ $model->id }}" data-image="{{ $model->image_url }}" @selected((string) old('bike_model_id', $sparePart->bike_model_id) === (string) $model->id)>
                                {{ $model->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('bike_model_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="part_number" class="form-label small fw-semibold">Part Number / Barcode <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        id="part_number"
                        name="part_number"
                        value="{{ old('part_number', $sparePart->part_number) }}"
                        class="form-control form-control-sm text-uppercase @error('part_number') is-invalid @enderror"
                        required
                    >
                    @error('part_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="name" class="form-label small fw-semibold">Part Name <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $sparePart->name) }}"
                        class="form-control form-control-sm @error('name') is-invalid @enderror"
                        required
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-3">
                    <label for="category" class="form-label small fw-semibold">Category</label>
                    <select id="category" name="category" class="form-select form-select-sm @error('category') is-invalid @enderror">
                        <option value="">Select Category...</option>
                        @foreach (['Engine', 'Brakes', 'Transmission', 'Electrical', 'Cables', 'Body & Frame', 'Consumables'] as $cat)
                            <option value="{{ $cat }}" @selected(old('category', $sparePart->category) === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                    @error('category')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-3">
                    <label for="unit_price" class="form-label small fw-semibold">Unit Price (PKR)</label>
                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        id="unit_price"
                        name="unit_price"
                        value="{{ old('unit_price', $sparePart->unit_price) }}"
                        class="form-control form-control-sm @error('unit_price') is-invalid @enderror"
                    >
                    @error('unit_price')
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
                            @checked(old('is_active', $sparePart->is_active))
                        >
                        <label class="form-check-label small fw-semibold" for="is_active">Active Part</label>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('spare-parts.index') }}" class="btn btn-light btn-sm border rounded-2 px-3">Cancel</a>
                <button type="submit" class="btn btn-honda btn-sm rounded-2 px-4 fw-semibold">
                    <i class="bi bi-check-lg me-1"></i>Update Part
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
            function formatBikeModel(state) {
                if (!state.id) {
                    return state.text;
                }
                const img = $(state.element).data('image');
                if (!img) {
                    return state.text;
                }
                return $(
                    '<span class="d-inline-flex align-items-center gap-2">' +
                        '<img src="' + img + '" alt="" class="rounded border bg-light" style="width: 26px; height: 20px; object-fit: contain; padding: 1px;">' +
                        '<span>' + state.text + '</span>' +
                    '</span>'
                );
            }

            $('.select2-model').select2({
                theme: 'bootstrap-5',
                placeholder: 'Search & select bike model...',
                allowClear: true,
                width: '100%',
                templateResult: formatBikeModel,
                templateSelection: formatBikeModel
            });
        });
    </script>
@endpush
