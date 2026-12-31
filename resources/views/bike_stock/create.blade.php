@extends('layouts.app')

@section('title', 'Add Bike Stock — Fateh Jang Honda')
@section('page-title', 'Add Bike Stock')
@section('page-subtitle', 'Record incoming motorcycles, calculate GST, and update showroom stock')

@push('styles')
    <style>
        .readonly-box {
            background-color: #F1F5F9 !important;
            color: #0F172A;
            font-weight: 600;
            cursor: default;
        }
    </style>
@endpush

@section('content')
    <div class="vip-card p-3 p-md-4 w-100">
        <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-3">
            <h2 class="h6 fw-bold mb-0"><i class="bi bi-bicycle text-honda me-1"></i>Bike Stock Allocation Entry</h2>
            <a href="{{ route('bike-stock.index') }}" class="btn btn-light btn-sm border rounded-2">
                <i class="bi bi-arrow-left me-1"></i>Back
            </a>
        </div>

        <form action="{{ route('bike-stock.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="bike_model_id" class="form-label small fw-semibold mb-1">Bike Model <span class="text-danger">*</span></label>
                    <select id="bike_model_id" name="bike_model_id" class="form-select form-select-sm @error('bike_model_id') is-invalid @enderror" required onchange="prefillModelInfo(this)">
                        <option value="">Select Honda Model...</option>
                        @foreach ($bikeModels as $model)
                            <option
                                value="{{ $model->id }}"
                                data-price="{{ (float) $model->price }}"
                                data-stock="{{ (int) $model->stock_qty }}"
                                @selected((string) old('bike_model_id') === (string) $model->id)
                            >
                                {{ $model->name }} (Current Stock: {{ $model->stock_qty }} Units)
                            </option>
                        @endforeach
                    </select>
                    @error('bike_model_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-6 col-md-3">
                    <label class="form-label small fw-semibold mb-1">Available Stock</label>
                    <input type="text" id="ro_stock" class="form-control form-control-sm readonly-box text-success" value="0 Units" readonly>
                </div>

                <div class="col-6 col-md-3">
                    <label for="allocation_date" class="form-label small fw-semibold mb-1">Opening / Allocation Date <span class="text-danger">*</span></label>
                    <input type="date" id="allocation_date" name="allocation_date" value="{{ old('allocation_date', now('Asia/Karachi')->toDateString()) }}" class="form-control form-control-sm @error('allocation_date') is-invalid @enderror" required>
                    @error('allocation_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-6 col-md-3">
                    <label for="quantity" class="form-label small fw-semibold mb-1">Stock Quantity (Units) <span class="text-danger">*</span></label>
                    <input type="number" min="1" id="quantity" name="quantity" value="{{ old('quantity', 1) }}" class="form-control form-control-sm fw-bold @error('quantity') is-invalid @enderror" required oninput="recalcBikeGst()">
                    @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-6 col-md-3">
                    <label for="purchase_price" class="form-label small fw-semibold mb-1">Purchase Price (PKR) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" min="0" id="purchase_price" name="purchase_price" value="{{ old('purchase_price') }}" class="form-control form-control-sm @error('purchase_price') is-invalid @enderror" placeholder="e.g. 145000" required oninput="recalcBikeGst()">
                    @error('purchase_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-6 col-md-3">
                    <label for="sale_price" class="form-label small fw-semibold mb-1">Sale Price (PKR) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" min="0" id="sale_price" name="sale_price" value="{{ old('sale_price') }}" class="form-control form-control-sm fw-bold text-danger @error('sale_price') is-invalid @enderror" placeholder="e.g. 159900" required>
                    @error('sale_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-6 col-md-3">
                    <label for="gst_percentage" class="form-label small fw-semibold mb-1">GST (%) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" min="0" max="100" id="gst_percentage" name="gst_percentage" value="{{ old('gst_percentage', 18) }}" class="form-control form-control-sm @error('gst_percentage') is-invalid @enderror" required oninput="recalcBikeGst()">
                    @error('gst_percentage')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-6 col-md-4">
                    <label for="gst_rate_display" class="form-label small fw-semibold mb-1">GST Rate / Unit (PKR)</label>
                    <input type="text" id="gst_rate_display" class="form-control form-control-sm readonly-box" value="PKR 0.00" readonly>
                </div>

                <div class="col-6 col-md-4">
                    <label for="net_cost_display" class="form-label small fw-semibold mb-1">Purchase + GST / Unit</label>
                    <input type="text" id="net_cost_display" class="form-control form-control-sm readonly-box" value="PKR 0.00" readonly>
                </div>

                <div class="col-12 col-md-4">
                    <label for="total_cost_display" class="form-label small fw-semibold mb-1">Total Stock Cost (incl. GST)</label>
                    <input type="text" id="total_cost_display" class="form-control form-control-sm readonly-box text-primary" value="PKR 0.00" readonly>
                </div>

                <div class="col-12">
                    <label for="remarks" class="form-label small fw-semibold mb-1">Remarks</label>
                    <input type="text" id="remarks" name="remarks" value="{{ old('remarks') }}" class="form-control form-control-sm" placeholder="e.g. Atlas Honda Lot #, Invoice #...">
                </div>
            </div>

            <div class="d-flex flex-column-reverse flex-sm-row justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('bike-stock.index') }}" class="btn btn-light btn-sm border rounded-2 px-3 py-2">Cancel</a>
                <button type="submit" class="btn btn-honda btn-sm rounded-2 px-4 py-2 fw-semibold">
                    <i class="bi bi-check-lg me-1"></i>Save Bike Stock
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        function prefillModelInfo(selectEl) {
            const opt = selectEl.options[selectEl.selectedIndex];
            const price = opt ? parseFloat(opt.dataset.price || '0') : 0;
            const stock = opt ? parseInt(opt.dataset.stock || '0', 10) : 0;

            const roStock = document.getElementById('ro_stock');
            if (roStock) {
                roStock.value = stock + ' Units';
            }

            const saleInput = document.getElementById('sale_price');
            if (saleInput && price > 0) {
                saleInput.value = price;
            }
        }

        function recalcBikeGst() {
            const purchase = parseFloat(document.getElementById('purchase_price').value) || 0;
            const gstPct = parseFloat(document.getElementById('gst_percentage').value) || 0;
            const qty = parseInt(document.getElementById('quantity').value, 10) || 0;

            const gstRate = (purchase * gstPct) / 100;
            const netPerUnit = purchase + gstRate;
            const totalBill = netPerUnit * qty;

            document.getElementById('gst_rate_display').value = 'PKR ' + gstRate.toFixed(2);
            document.getElementById('net_cost_display').value = 'PKR ' + netPerUnit.toFixed(2);
            document.getElementById('total_cost_display').value = 'PKR ' + totalBill.toLocaleString('en-PK', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            const selectEl = document.getElementById('bike_model_id');
            if (selectEl && selectEl.value) {
                prefillModelInfo(selectEl);
            }
            recalcBikeGst();
        });
    </script>
@endpush
