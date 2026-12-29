@extends('layouts.app')

@section('title', 'Add Stock — Fateh Jang Honda')
@section('page-title', 'Add Parts Stock')
@section('page-subtitle', 'Allocate opening/new stock, calculate GST, and update POS sale price')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">
    <style>
        .select2-container--bootstrap-5 .select2-selection {
            min-height: 36px;
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
            border-radius: 0.45rem;
        }
        .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
            line-height: 1.5;
        }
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
            <h2 class="h6 fw-bold mb-0"><i class="bi bi-box-seam text-honda me-1"></i>Stock Allocation Entry</h2>
            <a href="{{ route('inventory.index') }}" class="btn btn-light btn-sm border rounded-2">
                <i class="bi bi-arrow-left me-1"></i>Back
            </a>
        </div>

        <form action="{{ route('inventory.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <!-- Select Part -->
                <div class="col-12">
                    <label for="spare_part_id" class="form-label small fw-semibold mb-1">Select Spare Part <span class="text-danger">*</span></label>
                    <select id="spare_part_id" name="spare_part_id" class="form-select form-select-sm select2-part @error('spare_part_id') is-invalid @enderror" required>
                        <option value="">Search by part name or part number...</option>
                        @foreach ($parts as $part)
                            <option
                                value="{{ $part->id }}"
                                data-name="{{ $part->name }}"
                                data-number="{{ $part->part_number }}"
                                data-model="{{ $part->bikeModel?->name ?? 'Universal' }}"
                                data-stock="{{ $part->stock_qty }}"
                                data-sale="{{ (float) $part->unit_price }}"
                                data-purchase="{{ (float) $part->purchase_price }}"
                                @selected((string) old('spare_part_id') === (string) $part->id)
                            >
                                {{ $part->part_number }} — {{ $part->name }} ({{ $part->bikeModel?->name ?? 'Universal' }})
                            </option>
                        @endforeach
                    </select>
                    @error('spare_part_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Read-Only Part Info Strip -->
                <div class="col-12">
                    <div class="border rounded-3 p-2 p-sm-3 bg-light bg-opacity-50">
                        <div class="row g-2">
                            <div class="col-12 col-sm-6 col-md-3">
                                <label class="form-label mb-1 text-muted fw-semibold" style="font-size: 0.68rem;">PART NAME</label>
                                <input type="text" id="ro_name" class="form-control form-control-sm readonly-box" value="—" readonly>
                            </div>
                            <div class="col-6 col-sm-6 col-md-3">
                                <label class="form-label mb-1 text-muted fw-semibold" style="font-size: 0.68rem;">PART NUMBER</label>
                                <input type="text" id="ro_number" class="form-control form-control-sm readonly-box" value="—" readonly>
                            </div>
                            <div class="col-6 col-sm-6 col-md-2">
                                <label class="form-label mb-1 text-muted fw-semibold" style="font-size: 0.68rem;">BIKE MODEL</label>
                                <input type="text" id="ro_model" class="form-control form-control-sm readonly-box" value="—" readonly>
                            </div>
                            <div class="col-6 col-sm-6 col-md-2">
                                <label class="form-label mb-1 text-muted fw-semibold" style="font-size: 0.68rem;">AVAILABLE STOCK</label>
                                <input type="text" id="ro_stock" class="form-control form-control-sm readonly-box text-success" value="0 Units" readonly>
                            </div>
                            <div class="col-6 col-sm-6 col-md-2">
                                <label class="form-label mb-1 text-muted fw-semibold" style="font-size: 0.68rem;">CURRENT POS RATE</label>
                                <input type="text" id="ro_sale" class="form-control form-control-sm readonly-box text-danger" value="PKR 0" readonly>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stock & Pricing Inputs -->
                <div class="col-6 col-md-3">
                    <label for="allocation_date" class="form-label small fw-semibold mb-1">Opening / Allocation Date <span class="text-danger">*</span></label>
                    <input
                        type="date"
                        id="allocation_date"
                        name="allocation_date"
                        value="{{ old('allocation_date', date('Y-m-d')) }}"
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
                        value="{{ old('quantity') }}"
                        class="form-control form-control-sm fw-bold @error('quantity') is-invalid @enderror"
                        placeholder="e.g. 20"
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
                        value="{{ old('purchase_price') }}"
                        class="form-control form-control-sm @error('purchase_price') is-invalid @enderror"
                        placeholder="e.g. 500"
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
                        value="{{ old('sale_price') }}"
                        class="form-control form-control-sm fw-bold text-danger @error('sale_price') is-invalid @enderror"
                        placeholder="e.g. 620"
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
                        value="{{ old('gst_percentage', 18) }}"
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
                        value="{{ old('remarks') }}"
                        class="form-control form-control-sm @error('remarks') is-invalid @enderror"
                        placeholder="Optional supplier bill #, batch, or remarks..."
                    >
                    @error('remarks')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex flex-column-reverse flex-sm-row justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('inventory.index') }}" class="btn btn-light btn-sm border rounded-2 px-3 py-2">Cancel</a>
                <button type="submit" class="btn btn-honda btn-sm rounded-2 px-4 py-2 fw-semibold">
                    <i class="bi bi-check-lg me-1"></i>Save Stock &amp; Update POS Rate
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
            function recalcGst() {
                const purchase = parseFloat($('#purchase_price').val()) || 0;
                const gstPct = parseFloat($('#gst_percentage').val()) || 0;
                const qty = parseInt($('#quantity').val(), 10) || 0;

                const gstRate = (purchase * gstPct) / 100;
                const netPerUnit = purchase + gstRate;
                const totalBill = netPerUnit * qty;

                $('#gst_rate_display').val('PKR ' + gstRate.toFixed(2));
                $('#net_cost_display').val('PKR ' + netPerUnit.toFixed(2));
                $('#total_cost_display').val('PKR ' + totalBill.toLocaleString('en-PK', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
            }

            function populateReadonlyFields() {
                const opt = $('#spare_part_id').find(':selected');
                if (!opt.val()) {
                    $('#ro_name, #ro_number, #ro_model').val('—');
                    $('#ro_stock').val('0 Units');
                    $('#ro_sale').val('PKR 0');
                    return;
                }

                $('#ro_name').val(opt.data('name') || '—');
                $('#ro_number').val(opt.data('number') || '—');
                $('#ro_model').val(opt.data('model') || '—');
                $('#ro_stock').val((opt.data('stock') || 0) + ' Units');
                $('#ro_sale').val('PKR ' + Math.round(opt.data('sale') || 0).toLocaleString());

                if (!$('#sale_price').data('manual') && opt.data('sale') > 0) {
                    $('#sale_price').val(opt.data('sale'));
                }
                if (!$('#purchase_price').data('manual') && opt.data('purchase') > 0) {
                    $('#purchase_price').val(opt.data('purchase'));
                }

                recalcGst();
            }

            $('.select2-part').select2({
                theme: 'bootstrap-5',
                placeholder: 'Search by part name or part number...',
                allowClear: true,
                width: '100%'
            }).on('change', populateReadonlyFields);

            $('#sale_price').on('input', function () {
                $(this).data('manual', this.value !== '');
            });

            $('#purchase_price').on('input', function () {
                $(this).data('manual', this.value !== '');
                recalcGst();
            });

            $('#gst_percentage, #quantity').on('input', recalcGst);

            populateReadonlyFields();
            recalcGst();
        });
    </script>
@endpush
