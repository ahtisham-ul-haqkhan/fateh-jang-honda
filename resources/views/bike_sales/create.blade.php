@extends('layouts.app')

@section('title', 'Showroom Entry & Bike Sale — Fateh Jang Honda')
@section('page-title', 'Showroom Entry & Bike Sale')
@section('page-subtitle', 'One screen for Bike Sale, Advance Booking, Payment Received, and Cash Refund')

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
        .mode-btn {
            border: 1px solid #DCE1E8;
            background: #F8FAFC;
            color: #334155;
            font-size: 0.78rem;
            font-weight: 600;
            border-radius: 0.6rem;
            padding: 0.55rem 0.5rem;
            transition: all 0.15s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
        }
        .mode-btn.active {
            background: var(--honda-red);
            border-color: var(--honda-red);
            color: #FFFFFF;
            box-shadow: 0 4px 12px rgba(204, 0, 0, 0.22);
        }
        @media (max-width: 575.98px) {
            .mode-btn {
                font-size: 0.73rem;
                padding: 0.5rem 0.35rem;
            }
            .form-control-sm, .form-select-sm {
                min-height: 36px;
                font-size: 0.85rem;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $activeMode = old('entry_mode', $defaultMode);
        $preselectedCustomerId = old('customer_id', request('customer_id'));
        $preselectedCustomer = $preselectedCustomerId
            ? $customers->firstWhere('id', (int) $preselectedCustomerId)
            : null;
        $bikeModelsJson = $bikeModels->map(fn ($m) => [
            'id' => $m->id,
            'name' => $m->name,
            'price' => (float) $m->price,
            'image' => $m->image_url,
        ])->values();
    @endphp

    <div class="vip-card p-2 p-sm-3 p-md-4 w-100">
        <div class="d-flex align-items-center justify-content-between gap-2 border-bottom pb-2 mb-3">
            <div>
                <h2 class="h6 fw-bold mb-0">
                    @if ($preselectedCustomer)
                        {{ $preselectedCustomer->name }}
                        <span class="text-muted fw-normal" style="font-size: 0.78rem;">({{ $preselectedCustomer->phone }})</span>
                    @else
                        Transaction Type
                    @endif
                </h2>
                @if ($preselectedCustomer)
                    @php $pBal = (float) $preselectedCustomer->net_balance; @endphp
                    @if ($pBal > 0)
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill" style="font-size: 0.68rem;">Khata: Advance PKR {{ number_format($pBal, 0) }}</span>
                    @elseif ($pBal < 0)
                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill" style="font-size: 0.68rem;">Khata: Udhar PKR {{ number_format(abs($pBal), 0) }}</span>
                    @else
                        <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill" style="font-size: 0.68rem;">Khata: Settled</span>
                    @endif
                @else
                    <small class="text-muted d-none d-sm-inline">Choose what the customer is doing — only relevant fields show.</small>
                @endif
            </div>
            <a href="{{ $preselectedCustomer ? route('customer-ledger.show', $preselectedCustomer) : route('bike-sales.index') }}" class="btn btn-light btn-sm border rounded-2">
                <i class="bi bi-arrow-left me-1"></i>Back
            </a>
        </div>

        <!-- 4 Clear Mobile-Friendly Mode Selector Pills -->
        <div class="row g-2 mb-3" id="modeSelector">
            <div class="col-6 col-md-3">
                <button type="button" class="btn mode-btn w-100 {{ $activeMode === 'sale' ? 'active' : '' }}" data-mode="sale">
                    <i class="bi bi-bicycle"></i><span>Bike Sale</span>
                </button>
            </div>
            <div class="col-6 col-md-3">
                <button type="button" class="btn mode-btn w-100 {{ $activeMode === 'advance' ? 'active' : '' }}" data-mode="advance">
                    <i class="bi bi-wallet2"></i><span>Advance</span>
                </button>
            </div>
            <div class="col-6 col-md-3">
                <button type="button" class="btn mode-btn w-100 {{ $activeMode === 'payment' ? 'active' : '' }}" data-mode="payment">
                    <i class="bi bi-cash-stack"></i><span>Payment</span>
                </button>
            </div>
            <div class="col-6 col-md-3">
                <button type="button" class="btn mode-btn w-100 {{ $activeMode === 'refund' ? 'active' : '' }}" data-mode="refund">
                    <i class="bi bi-arrow-return-left"></i><span>Refund</span>
                </button>
            </div>
        </div>

        <form action="{{ route('bike-sales.store') }}" method="POST">
            @csrf
            <input type="hidden" name="entry_mode" id="entry_mode" value="{{ $activeMode }}">

            <div class="row g-2 g-sm-3">
                @if ($preselectedCustomer)
                    <input
                        type="hidden"
                        id="customer_id"
                        name="customer_id"
                        value="{{ $preselectedCustomer->id }}"
                        data-balance="{{ (float) $preselectedCustomer->net_balance }}"
                        data-models='@json($preselectedCustomer->related_model_ids)'
                    >
                @else
                    <!-- Customer + Live Balance -->
                    <div class="col-12 col-md-6">
                        <label for="customer_id" class="form-label small fw-semibold mb-1">Customer <span class="text-danger">*</span></label>
                        <select id="customer_id" name="customer_id" class="form-select form-select-sm select2-customer @error('customer_id') is-invalid @enderror" required>
                            <option value="">Search &amp; select customer...</option>
                            @foreach ($customers as $customer)
                                <option
                                    value="{{ $customer->id }}"
                                    data-balance="{{ (float) $customer->net_balance }}"
                                    data-models='@json($customer->related_model_ids)'
                                    @selected((string) old('customer_id') === (string) $customer->id)
                                >
                                    {{ $customer->name }} ({{ $customer->phone }})
                                </option>
                            @endforeach
                        </select>
                        <div id="customerBalanceBadge" class="mt-1 small"></div>
                        @error('customer_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                @endif

                <!-- Bike Model with Large Image -->
                <div class="col-12 {{ $preselectedCustomer ? 'col-md-4' : 'col-md-6' }}">
                    <label for="bike_model_id" class="form-label small fw-semibold mb-1">Honda Bike Model <span class="text-danger">*</span></label>
                    <select id="bike_model_id" name="bike_model_id" class="form-select form-select-sm select2-model @error('bike_model_id') is-invalid @enderror" required>
                        <option value="">Search &amp; select bike model...</option>
                    </select>
                    <small id="modelFilterHint" class="text-muted d-none" style="font-size: 0.7rem;"></small>
                    @error('bike_model_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Diary / Receipt / Manual Invoice # (Hidden in Refund mode) -->
                <div class="col-12 col-sm-6 col-md-4 refund-hide-field">
                    <label for="manual_invoice_no" class="form-label small fw-semibold mb-1" id="refLabel">Manual / Diary Invoice #</label>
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

                <!-- Date -->
                <div class="col-6 col-md-4">
                    <label for="sale_date" class="form-label small fw-semibold mb-1">Date <span class="text-danger">*</span></label>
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

                <!-- Amount (Max 900,000 / 9 Lakh) -->
                <div class="col-6 col-md-4">
                    <label for="sale_amount" class="form-label small fw-semibold mb-1" id="amountLabel">Amount (PKR) <span class="text-danger">*</span></label>
                    <input
                        type="number"
                        step="0.01"
                        min="1"
                        max="900000"
                        id="sale_amount"
                        name="sale_amount"
                        value="{{ old('sale_amount') }}"
                        class="form-control form-control-sm fw-bold max-9lakh @error('sale_amount') is-invalid @enderror"
                        placeholder="Max 900,000"
                        required
                    >
                    @error('sale_amount')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Sale-only Initial Payment -->
                <div class="col-6 col-md-4 sale-only-field">
                    <label for="initial_payment" class="form-label small fw-semibold mb-1">Paid Now (Optional)</label>
                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        max="900000"
                        id="initial_payment"
                        name="initial_payment"
                        value="{{ old('initial_payment', 0) }}"
                        class="form-control form-control-sm max-9lakh @error('initial_payment') is-invalid @enderror"
                        placeholder="Max 900,000"
                    >
                    @error('initial_payment')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Payment Method -->
                <div class="col-6 col-md-4">
                    <label for="payment_method" class="form-label small fw-semibold mb-1">Method</label>
                    <select id="payment_method" name="payment_method" class="form-select form-select-sm">
                        @foreach (['Cash', 'Bank Transfer', 'JazzCash / Easypaisa', 'Cheque'] as $method)
                            <option value="{{ $method }}" @selected(old('payment_method', 'Cash') === $method)>{{ $method }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Sale-only Vehicle Details -->
                <div class="col-6 col-md-4 sale-only-field">
                    <label for="chassis_no" class="form-label small fw-semibold mb-1">Chassis #</label>
                    <input type="text" id="chassis_no" name="chassis_no" value="{{ old('chassis_no') }}" class="form-control form-control-sm" placeholder="Optional">
                </div>

                <div class="col-6 col-md-4 sale-only-field">
                    <label for="engine_no" class="form-label small fw-semibold mb-1">Engine #</label>
                    <input type="text" id="engine_no" name="engine_no" value="{{ old('engine_no') }}" class="form-control form-control-sm" placeholder="Optional">
                </div>

                <div class="col-12 col-md-4 sale-only-field">
                    <label for="color" class="form-label small fw-semibold mb-1">Color</label>
                    <input type="text" id="color" name="color" value="{{ old('color') }}" class="form-control form-control-sm" placeholder="e.g. Red">
                </div>

                <div class="col-12">
                    <label for="notes" class="form-label small fw-semibold mb-1">Notes</label>
                    <input type="text" id="notes" name="notes" value="{{ old('notes') }}" class="form-control form-control-sm" placeholder="Optional note (e.g. 20k advance for CG 125)">
                </div>
            </div>

            <div class="d-flex flex-column-reverse flex-sm-row justify-content-end gap-2 mt-3 pt-3 border-top">
                <a href="{{ route('bike-sales.index') }}" class="btn btn-light btn-sm border rounded-2 px-3 py-2">Cancel</a>
                <button type="submit" class="btn btn-honda btn-sm rounded-2 px-4 py-2 fw-semibold" id="submitBtn">
                    <i class="bi bi-check-lg me-1"></i>Save &amp; Post to Khata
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
            const allModels = @json($bikeModelsJson);
            const oldModelId = @json((string) old('bike_model_id', ''));

            function formatBikeOption(state) {
                if (!state.id) return state.text;
                const img = $(state.element).data('image');
                if (!img) return state.text;
                return $(
                    '<span class="d-inline-flex align-items-center gap-2 py-1">' +
                        '<img src="' + img + '" alt="" class="rounded border bg-white" style="width: 42px; height: 32px; object-fit: contain; padding: 2px;">' +
                        '<span class="fw-semibold">' + state.text + '</span>' +
                    '</span>'
                );
            }

            function formatBikeSelection(state) {
                if (!state.id) return state.text;
                const img = $(state.element).data('image');
                if (!img) return state.text;
                return $(
                    '<span class="d-inline-flex align-items-center gap-2">' +
                        '<img src="' + img + '" alt="" class="rounded border bg-white" style="width: 26px; height: 20px; object-fit: contain; padding: 1px;">' +
                        '<span>' + state.text + '</span>' +
                    '</span>'
                );
            }

            function getSelectedCustomerMeta() {
                const el = $('#customer_id');
                if (el.is('input[type="hidden"]')) {
                    return {
                        id: el.val(),
                        balance: el.data('balance'),
                        models: el.data('models') || []
                    };
                }
                const opt = el.find(':selected');
                return {
                    id: el.val(),
                    balance: opt.data('balance'),
                    models: opt.data('models') || []
                };
            }

            function rebuildBikeModelSelect() {
                const mode = $('#entry_mode').val();
                const customerMeta = getSelectedCustomerMeta();
                const relatedIds = customerMeta.models || [];
                const restrictToCustomer = (mode === 'payment' || mode === 'refund');
                const currentVal = $('#bike_model_id').val() || oldModelId;

                let list = allModels;
                const hint = $('#modelFilterHint');

                if (restrictToCustomer) {
                    if (!customerMeta.id) {
                        list = [];
                        hint.text('Select a customer first to see their booked/sold bike models.').removeClass('d-none');
                    } else {
                        list = allModels.filter(m => relatedIds.includes(m.id));
                        if (list.length === 0) {
                            hint.text('No prior advance or bike sale found for this customer.').removeClass('d-none');
                        } else {
                            hint.text('Showing only models with prior advance or bike sale for this customer.').removeClass('d-none');
                        }
                    }
                } else {
                    hint.addClass('d-none');
                }

                const select = $('#bike_model_id');
                if (select.hasClass('select2-hidden-accessible')) {
                    select.select2('destroy');
                }
                select.empty().append('<option value="">Search &amp; select bike model...</option>');

                list.forEach(m => {
                    const label = mode === 'sale'
                        ? `${m.name} (PKR ${Math.round(m.price).toLocaleString()})`
                        : m.name;
                    const opt = $('<option></option>')
                        .val(m.id)
                        .text(label)
                        .attr('data-price', m.price)
                        .attr('data-image', m.image || '');
                    if (String(m.id) === String(currentVal)) {
                        opt.prop('selected', true);
                    }
                    select.append(opt);
                });

                if (restrictToCustomer && list.length === 1) {
                    select.val(String(list[0].id));
                }

                select.select2({
                    theme: 'bootstrap-5',
                    placeholder: 'Search & select bike model...',
                    allowClear: true,
                    width: '100%',
                    templateResult: formatBikeOption,
                    templateSelection: formatBikeSelection
                });
            }

            function updateCustomerState() {
                const customerMeta = getSelectedCustomerMeta();
                const box = $('#customerBalanceBadge');
                if (box.length) {
                    if (customerMeta.balance === undefined || !customerMeta.id) {
                        box.html('');
                    } else {
                        const num = parseFloat(customerMeta.balance) || 0;
                        if (num > 0) {
                            box.html('<span class="badge bg-success bg-opacity-10 text-success rounded-pill">Khata: Advance Jama PKR ' + Math.round(num).toLocaleString() + '</span>');
                        } else if (num < 0) {
                            box.html('<span class="badge bg-danger bg-opacity-10 text-danger rounded-pill">Khata: Udhar Receivable PKR ' + Math.round(Math.abs(num)).toLocaleString() + '</span>');
                        } else {
                            box.html('<span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill">Khata: Settled (PKR 0)</span>');
                        }
                    }
                }
                rebuildBikeModelSelect();
            }

            if ($('#customer_id').is('select')) {
                $('.select2-customer').select2({
                    theme: 'bootstrap-5',
                    placeholder: 'Search & select customer...',
                    allowClear: true,
                    width: '100%'
                }).on('change', updateCustomerState);
            }

            $('#bike_model_id').on('change', function () {
                if ($('#entry_mode').val() === 'sale') {
                    const price = $(this).find(':selected').data('price');
                    if (price && !$('#sale_amount').data('manual')) {
                        $('#sale_amount').val(price);
                    }
                }
            });

            $('.max-9lakh').on('input', function () {
                const val = parseFloat(this.value);
                if (!isNaN(val) && val > 900000) {
                    this.value = 900000;
                }
                if (this.id === 'sale_amount') {
                    $(this).data('manual', this.value !== '');
                }
            });

            function applyMode(mode) {
                $('#entry_mode').val(mode);
                $('#modeSelector .mode-btn').removeClass('active');
                $('#modeSelector .mode-btn[data-mode="' + mode + '"]').addClass('active');

                const isSale = mode === 'sale';
                const isRefund = mode === 'refund';

                $('.sale-only-field').toggleClass('d-none', !isSale);
                $('.refund-hide-field').toggleClass('d-none', isRefund);

                if (mode === 'sale') {
                    $('#amountLabel').html('Sale Amount (PKR) <span class="text-danger">*</span>');
                    $('#refLabel').text('Manual / Diary Invoice #');
                    $('#submitBtn').html('<i class="bi bi-check-lg me-1"></i>Complete Sale &amp; Post to Khata');
                } else if (mode === 'advance') {
                    $('#amountLabel').html('Advance Amount (PKR) <span class="text-danger">*</span>');
                    $('#refLabel').text('Diary / Receipt #');
                    $('#submitBtn').html('<i class="bi bi-check-lg me-1"></i>Save Advance to Khata');
                } else if (mode === 'payment') {
                    $('#amountLabel').html('Payment Received (PKR) <span class="text-danger">*</span>');
                    $('#refLabel').text('Diary / Receipt #');
                    $('#submitBtn').html('<i class="bi bi-check-lg me-1"></i>Save Payment to Khata');
                } else if (mode === 'refund') {
                    $('#amountLabel').html('Refund Amount (PKR) <span class="text-danger">*</span>');
                    $('#submitBtn').html('<i class="bi bi-check-lg me-1"></i>Save Refund to Khata');
                }

                rebuildBikeModelSelect();
            }

            $('#modeSelector .mode-btn').on('click', function () {
                applyMode($(this).data('mode'));
            });

            updateCustomerState();
            applyMode($('#entry_mode').val());
        });
    </script>
@endpush
