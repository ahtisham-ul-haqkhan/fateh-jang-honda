@extends('layouts.app')

@section('title', 'New Bike Sale — Fateh Jang Honda')
@section('page-title', 'New Bike Sale')
@section('page-subtitle', 'Record bike delivery with system & manual diary invoice number')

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
            <h2 class="h6 fw-bold mb-0">Record Bike Sale</h2>
            <a href="{{ route('bike-sales.index') }}" class="btn btn-light btn-sm border rounded-2">
                <i class="bi bi-arrow-left me-1"></i>Back
            </a>
        </div>

        <form action="{{ route('bike-sales.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <label for="sales_number" class="form-label small fw-semibold">System Sales Number</label>
                    <input
                        type="text"
                        id="sales_number"
                        name="sales_number"
                        value="{{ old('sales_number', $nextSalesNumber) }}"
                        class="form-control form-control-sm text-uppercase @error('sales_number') is-invalid @enderror"
                    >
                    @error('sales_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-4">
                    <label for="manual_invoice_no" class="form-label small fw-semibold">Manual / Diary Invoice #</label>
                    <input
                        type="text"
                        id="manual_invoice_no"
                        name="manual_invoice_no"
                        value="{{ old('manual_invoice_no') }}"
                        class="form-control form-control-sm @error('manual_invoice_no') is-invalid @enderror"
                        placeholder="e.g. Diary-1042"
                    >
                    @error('manual_invoice_no')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-4">
                    <label for="sale_date" class="form-label small fw-semibold">Sale / Delivery Date <span class="text-danger">*</span></label>
                    <input
                        type="date"
                        id="sale_date"
                        name="sale_date"
                        value="{{ old('sale_date', date('Y-m-d')) }}"
                        class="form-control form-control-sm @error('sale_date') is-invalid @enderror"
                        required
                    >
                    @error('sale_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="customer_id" class="form-label small fw-semibold">Customer <span class="text-danger">*</span></label>
                    <select id="customer_id" name="customer_id" class="form-select form-select-sm select2-customer @error('customer_id') is-invalid @enderror" required>
                        <option value="">Search &amp; select customer...</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" @selected((string) old('customer_id', request('customer_id')) === (string) $customer->id)>
                                {{ $customer->name }} ({{ $customer->phone }})
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="bike_model_id" class="form-label small fw-semibold">Honda Bike Model <span class="text-danger">*</span></label>
                    <select id="bike_model_id" name="bike_model_id" class="form-select form-select-sm select2-model @error('bike_model_id') is-invalid @enderror" required>
                        <option value="">Search &amp; select bike model...</option>
                        @foreach ($bikeModels as $model)
                            <option
                                value="{{ $model->id }}"
                                data-price="{{ (float) $model->price }}"
                                data-image="{{ $model->image_url }}"
                                @selected((string) old('bike_model_id') === (string) $model->id)
                            >
                                {{ $model->name }} (PKR {{ number_format((float) $model->price, 0) }})
                            </option>
                        @endforeach
                    </select>
                    @error('bike_model_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-4">
                    <label for="sale_amount" class="form-label small fw-semibold">Sale Amount (PKR) <span class="text-danger">*</span></label>
                    <input
                        type="number"
                        step="0.01"
                        min="1"
                        id="sale_amount"
                        name="sale_amount"
                        value="{{ old('sale_amount') }}"
                        class="form-control form-control-sm fw-bold @error('sale_amount') is-invalid @enderror"
                        placeholder="e.g. 238500"
                        required
                    >
                    @error('sale_amount')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-4">
                    <label for="initial_payment" class="form-label small fw-semibold">Payment Received Now (Optional)</label>
                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        id="initial_payment"
                        name="initial_payment"
                        value="{{ old('initial_payment', 0) }}"
                        class="form-control form-control-sm @error('initial_payment') is-invalid @enderror"
                        placeholder="e.g. 100000"
                    >
                    @error('initial_payment')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-4">
                    <label for="payment_method" class="form-label small fw-semibold">Payment Method</label>
                    <select id="payment_method" name="payment_method" class="form-select form-select-sm">
                        @foreach (['Cash', 'Bank Transfer', 'JazzCash / Easypaisa', 'Cheque'] as $method)
                            <option value="{{ $method }}" @selected(old('payment_method', 'Cash') === $method)>{{ $method }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-4">
                    <label for="chassis_no" class="form-label small fw-semibold">Chassis #</label>
                    <input type="text" id="chassis_no" name="chassis_no" value="{{ old('chassis_no') }}" class="form-control form-control-sm" placeholder="Optional">
                </div>

                <div class="col-12 col-md-4">
                    <label for="engine_no" class="form-label small fw-semibold">Engine #</label>
                    <input type="text" id="engine_no" name="engine_no" value="{{ old('engine_no') }}" class="form-control form-control-sm" placeholder="Optional">
                </div>

                <div class="col-12 col-md-4">
                    <label for="color" class="form-label small fw-semibold">Color</label>
                    <input type="text" id="color" name="color" value="{{ old('color') }}" class="form-control form-control-sm" placeholder="e.g. Red">
                </div>

                <div class="col-12">
                    <label for="notes" class="form-label small fw-semibold">Notes</label>
                    <input type="text" id="notes" name="notes" value="{{ old('notes') }}" class="form-control form-control-sm" placeholder="Optional delivery or booking note">
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('bike-sales.index') }}" class="btn btn-light btn-sm border rounded-2 px-3">Cancel</a>
                <button type="submit" class="btn btn-honda btn-sm rounded-2 px-4 fw-semibold">
                    <i class="bi bi-check-lg me-1"></i>Complete Sale &amp; Post to Khata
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
            $('.select2-customer').select2({
                theme: 'bootstrap-5',
                placeholder: 'Search & select customer...',
                allowClear: true,
                width: '100%'
            });

            function formatBikeModel(state) {
                if (!state.id) return state.text;
                const img = $(state.element).data('image');
                if (!img) return state.text;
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
            }).on('change', function () {
                const price = $(this).find(':selected').data('price');
                if (price && !$('#sale_amount').data('manual')) {
                    $('#sale_amount').val(price);
                }
            });

            $('#sale_amount').on('input', function () {
                $(this).data('manual', this.value !== '');
            });
        });
    </script>
@endpush
