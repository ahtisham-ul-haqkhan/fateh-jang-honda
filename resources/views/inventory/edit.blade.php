@extends('layouts.app')

@section('title', 'Edit Stock Entry — Fateh Jang Honda')
@section('page-title', 'Edit Stock Entry')
@section('page-subtitle', 'Update stock quantity, GST rate, and POS sale price')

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
            <h2 class="h6 fw-bold mb-0"><i class="bi bi-pencil-square text-honda me-1"></i>Edit Stock Allocation</h2>
            <a href="{{ route('inventory.index') }}" class="btn btn-light btn-sm border rounded-2">
                <i class="bi bi-arrow-left me-1"></i>Back
            </a>
        </div>

        <form action="{{ route('inventory.update', $inventory) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <!-- Read-Only Part Info Strip -->
                <div class="col-12">
                    <div class="border rounded-3 p-2 p-sm-3 bg-light bg-opacity-50">
                        <div class="row g-2">
                            <div class="col-12 col-sm-6 col-md-4">
                                <label class="form-label mb-1 text-muted fw-semibold" style="font-size: 0.68rem;">PART NAME</label>
                                <input type="text" class="form-control form-control-sm readonly-box" value="{{ $inventory->sparePart?->name ?? '—' }}" readonly>
                            </div>
                            <div class="col-6 col-sm-6 col-md-3">
                                <label class="form-label mb-1 text-muted fw-semibold" style="font-size: 0.68rem;">PART NUMBER</label>
                                <input type="text" class="form-control form-control-sm readonly-box" value="{{ $inventory->sparePart?->part_number ?? '—' }}" readonly>
                            </div>
                            <div class="col-6 col-sm-6 col-md-3">
                                <label class="form-label mb-1 text-muted fw-semibold" style="font-size: 0.68rem;">BIKE MODEL</label>
                                <input type="text" class="form-control form-control-sm readonly-box" value="{{ $inventory->sparePart?->bikeModel?->name ?? 'Universal' }}" readonly>
                            </div>
                            <div class="col-12 col-sm-6 col-md-2">
                                <label class="form-label mb-1 text-muted fw-semibold" style="font-size: 0.68rem;">CURRENT STOCK</label>
                                <input type="text" class="form-control form-control-sm readonly-box text-success" value="{{ $inventory->sparePart?->stock_qty ?? 0 }} Units" readonly>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <label for="allocation_date" class="form-label small fw-semibold mb-1">Opening / Allocation Date <span class="text-danger">*</span></label>
                    <input
                        type="date"
                        id="allocation_date"
                        name="allocation_date"
                        value="{{ old('allocation_date', $inventory->allocation_date?->format('Y-m-d')) }}"
                        class="form-control form-control-sm @error('allocation_date') is-invalid @enderror"
                        required
                    >
                    @error('allocation_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-6 col-md-3">
                    <label for="quantity" class="form-label small fw-semibold mb-1">Stock Quantity <span class="text-danger">*</span></label>
                    <input
                        type="number"
                        min="1"
                        id="quantity"
                        name="quantity"
                        value="{{ old('quantity', $inventory->quantity) }}"
                        class="form-control form-control-sm fw-bold @error('quantity') is-invalid @enderror"
                        required
                    >
                    @error('quantity')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-6 col-md-3">
                    <label for="purchase_price" class="form-label small fw-semibold mb-1">Purchase Price (PKR) <span class="text-danger">*</span></label>
                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        id="purchase_price"
                        name="purchase_price"
                        value="{{ old('purchase_price', $inventory->purchase_price) }}"
                        class="form-control form-control-sm @error('purchase_price') is-invalid @enderror"
                        required
                    >
                    @error('purchase_price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-6 col-md-3">
                    <label for="sale_price" class="form-label small fw-semibold mb-1">Sale Price for POS (PKR) <span class="text-danger">*</span></label>
                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        id="sale_price"
                        name="sale_price"
                        value="{{ old('sale_price', $inventory->sale_price) }}"
                        class="form-control form-control-sm fw-bold text-danger @error('sale_price') is-invalid @enderror"
                        required
                    >
                    @error('sale_price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-6 col-md-3">
                    <label for="gst_percentage" class="form-label small fw-semibold mb-1">GST (%) <span class="text-danger">*</span></label>
                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        max="100"
                        id="gst_percentage"
                        name="gst_percentage"
                        value="{{ old('gst_percentage', $inventory->gst_percentage) }}"
                        class="form-control form-control-sm @error('gst_percentage') is-invalid @enderror"
                        required
                    >
                    @error('gst_percentage')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-6 col-md-3">
                    <label for="gst_rate_display" class="form-label small fw-semibold mb-1">GST Rate / Unit (PKR)</label>
                    <input type="text" id="gst_rate_display" class="form-control form-control-sm readonly-box" value="PKR 0.00" readonly>
                </div>

                <div class="col-6 col-md-3">
                    <label for="net_cost_display" class="form-label small fw-semibold mb-1">Purchase + GST / Unit</label>
                    <input type="text" id="net_cost_display" class="form-control form-control-sm readonly-box" value="PKR 0.00" readonly>
                </div>

                <div class="col-6 col-md-3">
                    <label for="total_cost_display" class="form-label small fw-semibold mb-1">Total Stock Cost (incl. GST)</label>
                    <input type="text" id="total_cost_display" class="form-control form-control-sm readonly-box text-primary" value="PKR 0.00" readonly>
                </div>

                <div class="col-12">
                    <label for="remarks" class="form-label small fw-semibold mb-1">Remarks</label>
                    <input
                        type="text"
                        id="remarks"
                        name="remarks"
                        value="{{ old('remarks', $inventory->remarks) }}"
                        class="form-control form-control-sm @error('remarks') is-invalid @enderror"
                    >
                    @error('remarks')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex flex-column-reverse flex-sm-row justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('inventory.index') }}" class="btn btn-light btn-sm border rounded-2 px-3 py-2">Cancel</a>
                <button type="submit" class="btn btn-honda btn-sm rounded-2 px-4 py-2 fw-semibold">
                    <i class="bi bi-check-lg me-1"></i>Update Stock Entry
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    function recalcGst() {
        const purchase = parseFloat(document.getElementById('purchase_price').value) || 0;
        const gstPct = parseFloat(document.getElementById('gst_percentage').value) || 0;
        const qty = parseInt(document.getElementById('quantity').value, 10) || 0;

        const gstRate = (purchase * gstPct) / 100;
        const netPerUnit = purchase + gstRate;
        const totalBill = netPerUnit * qty;

        document.getElementById('gst_rate_display').value = 'PKR ' + gstRate.toFixed(2);
        document.getElementById('net_cost_display').value = 'PKR ' + netPerUnit.toFixed(2);
        document.getElementById('total_cost_display').value = 'PKR ' + totalBill.toLocaleString('en-PK', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    ['purchase_price', 'gst_percentage', 'quantity'].forEach(id => {
        document.getElementById(id)?.addEventListener('input', recalcGst);
    });
    recalcGst();
</script>
@endpush
