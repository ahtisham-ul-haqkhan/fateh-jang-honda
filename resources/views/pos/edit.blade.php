@extends('layouts.app')

@section('title', 'Edit POS Invoice #' . $sale->invoice_number . ' — Fateh Jang Honda')
@section('page-title', 'Edit POS Invoice #' . $sale->invoice_number)
@section('page-subtitle', 'Super Admin: update parts, mechanic mazdoori, discount, or customer payment (auto-syncs stock & POS Udhar)')

@section('page-actions')
    <a href="{{ route('pos.sales') }}" class="btn btn-light border btn-sm rounded-2 px-3 py-1 fw-semibold" style="font-size: 0.76rem;">
        <i class="bi bi-arrow-left me-1"></i> Back to POS Sales
    </a>
@endsection

@section('content')
    <form action="{{ route('pos.update', $sale) }}" method="POST" id="editPosInvoiceForm">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <!-- Left: Invoice Items -->
            <div class="col-12 col-lg-7">
                <div class="vip-card p-3 h-100">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div>
                            <h3 class="h6 fw-bold mb-0">Invoice Parts</h3>
                            <small class="text-muted" style="font-size: 0.74rem;">Add, remove, or adjust quantities (stock reverts &amp; re-deducts automatically)</small>
                        </div>
                    </div>

                    <!-- Add Part Row -->
                    <div class="row g-2 align-items-end mb-3 pb-3 border-bottom">
                        <div class="col-12 col-sm-7">
                            <label for="addPartSelect" class="form-label fw-semibold small mb-1">Add Spare Part</label>
                            <select id="addPartSelect" class="form-select form-select-sm bg-light">
                                <option value="">Select part to add...</option>
                                @foreach ($parts as $part)
                                    <option
                                        value="{{ $part->id }}"
                                        data-name="{{ $part->name }}"
                                        data-number="{{ $part->part_number }}"
                                        data-price="{{ (float) $part->unit_price }}"
                                    >
                                        {{ $part->part_number }} — {{ $part->name }} (PKR {{ number_format((float) $part->unit_price, 0) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6 col-sm-2">
                            <label for="addPartQty" class="form-label fw-semibold small mb-1">Qty</label>
                            <input type="number" id="addPartQty" min="1" value="1" class="form-control form-control-sm text-center">
                        </div>
                        <div class="col-6 col-sm-3">
                            <button type="button" class="btn btn-honda btn-sm w-100 rounded-2 fw-semibold" onclick="addEditItem()">
                                <i class="bi bi-plus-lg me-1"></i> Add
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-nowrap">
                            <thead>
                                <tr>
                                    <th>Part</th>
                                    <th class="text-end">Unit Price</th>
                                    <th class="text-center" style="width: 110px;">Qty</th>
                                    <th class="text-end">Total</th>
                                    <th class="text-end">Remove</th>
                                </tr>
                            </thead>
                            <tbody id="editItemsBody"></tbody>
                        </table>
                    </div>

                    <div id="noEditItemsMsg" class="text-center text-muted py-4 small d-none">
                        No spare parts on this invoice (Mechanic Mazdoori only).
                    </div>
                </div>
            </div>

            <!-- Right: Customer, Mechanic & Totals -->
            <div class="col-12 col-lg-5">
                <div class="vip-card p-3">
                    <h3 class="h6 fw-bold mb-3">Customer &amp; Billing Details</h3>

                    <div class="row g-2 mb-2">
                        <div class="col-5">
                            <label for="customer_type" class="form-label fw-semibold small mb-1">Customer Type</label>
                            <select id="customer_type" name="customer_type" class="form-select form-select-sm bg-light" onchange="toggleEditCustomerType()">
                                <option value="walkin" @selected(old('customer_type', $sale->customer_type) === 'walkin')>Walk-in</option>
                                <option value="registered" @selected(old('customer_type', $sale->customer_type) === 'registered')>Registered</option>
                            </select>
                        </div>
                        <div class="col-7" id="editWalkinWrap">
                            <label for="walkin_name" class="form-label fw-semibold small mb-1">Walk-in Name</label>
                            <input type="text" id="walkin_name" name="walkin_name" value="{{ old('walkin_name', $sale->customer_type === 'walkin' ? $sale->customer_name : '') }}" class="form-control form-control-sm" placeholder="Walk In Customer">
                        </div>
                        <div class="col-7 d-none" id="editRegisteredWrap">
                            <label for="customer_id" class="form-label fw-semibold small mb-1">Registered Customer</label>
                            <select id="customer_id" name="customer_id" class="form-select form-select-sm bg-light">
                                <option value="">Select Customer...</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}" @selected((string) old('customer_id', $sale->customer_id) === (string) $customer->id)>
                                        {{ $customer->name }} ({{ $customer->phone }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-7">
                            <label for="mechanic_id" class="form-label fw-semibold small mb-1">Mechanic (Optional)</label>
                            <select id="mechanic_id" name="mechanic_id" class="form-select form-select-sm bg-light">
                                <option value="">No Mechanic</option>
                                @foreach ($mechanics as $mechanic)
                                    <option value="{{ $mechanic->id }}" @selected((string) old('mechanic_id', $sale->mechanic_id) === (string) $mechanic->id)>
                                        {{ $mechanic->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-5">
                            <label for="labor_fee" class="form-label fw-semibold small mb-1">Mazdoori (PKR)</label>
                            <input type="number" step="0.01" min="0" id="labor_fee" name="labor_fee" value="{{ old('labor_fee', (float) $sale->labor_fee) }}" class="form-control form-control-sm text-end" oninput="recalcEditTotals()">
                        </div>
                    </div>

                    <div class="p-3 rounded-3 bg-light border mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Parts Total</span>
                            <span class="fw-semibold" id="editPartsTotal">PKR 0</span>
                        </div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Mechanic Mazdoori</span>
                            <span class="fw-semibold" id="editLaborDisplay">PKR 0</span>
                        </div>
                        <div class="d-flex justify-content-between small mb-2">
                            <span class="text-muted">FBR POS Fee</span>
                            <span class="fw-semibold">PKR {{ number_format((float) ($sale->fbr_pos_fee ?? 1), 0) }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center small mb-2">
                            <span class="text-muted">Discount (PKR)</span>
                            <input type="number" step="0.01" min="0" id="discount" name="discount" value="{{ old('discount', (float) $sale->discount) }}" class="form-control form-control-sm text-end bg-white" style="width: 110px;" oninput="recalcEditTotals()">
                        </div>
                        <div class="d-flex justify-content-between align-items-center small mb-2">
                            <span class="text-muted">Cash Received (PKR)</span>
                            <input type="number" step="0.01" min="0" id="cash_received" name="cash_received" value="{{ old('cash_received', (float) $sale->cash_received) }}" class="form-control form-control-sm text-end bg-white" style="width: 110px;">
                        </div>
                        <div class="d-flex justify-content-between fw-bold fs-6 border-top pt-2 mt-2">
                            <span>New Grand Total</span>
                            <span class="text-danger" id="editGrandTotal">PKR 0</span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-honda w-100 rounded-3 fw-semibold py-2">
                        <i class="bi bi-check-circle me-1"></i> Save Invoice Changes
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
    @php
        $initialEditItems = $sale->items
            ->filter(fn ($i) => $i->spare_part_id)
            ->map(fn ($i) => [
                'id' => (int) $i->spare_part_id,
                'name' => $i->part_name,
                'number' => $i->part_number,
                'price' => (float) $i->unit_price,
                'qty' => (int) $i->quantity,
            ])
            ->values();
    @endphp
    <script>
        const fbrFee = {{ (float) ($sale->fbr_pos_fee ?? 1) }};
        const editItems = @json($initialEditItems);

        function toggleEditCustomerType() {
            const type = document.getElementById('customer_type').value;
            const isReg = type === 'registered';
            document.getElementById('editRegisteredWrap').classList.toggle('d-none', !isReg);
            document.getElementById('editWalkinWrap').classList.toggle('d-none', isReg);

            const cashInput = document.getElementById('cash_received');
            if (cashInput) {
                cashInput.readOnly = !isReg;
                cashInput.classList.toggle('bg-light', !isReg);
            }
            recalcEditTotals();
        }

        function addEditItem() {
            const select = document.getElementById('addPartSelect');
            const opt = select.options[select.selectedIndex];
            const id = parseInt(select.value || '0', 10);
            const qty = Math.max(1, parseInt(document.getElementById('addPartQty').value || '1', 10));
            if (!id || !opt) return;

            const existing = editItems.find(i => i.id === id);
            if (existing) {
                existing.qty += qty;
            } else {
                editItems.push({
                    id: id,
                    name: opt.dataset.name,
                    number: opt.dataset.number,
                    price: parseFloat(opt.dataset.price || '0'),
                    qty: qty
                });
            }

            select.value = '';
            document.getElementById('addPartQty').value = 1;
            renderEditItems();
        }

        function updateEditQty(index, val) {
            const qty = Math.max(1, parseInt(val || '1', 10));
            editItems[index].qty = qty;
            renderEditItems();
        }

        function removeEditItem(index) {
            editItems.splice(index, 1);
            renderEditItems();
        }

        function renderEditItems() {
            const tbody = document.getElementById('editItemsBody');
            const emptyMsg = document.getElementById('noEditItemsMsg');
            tbody.innerHTML = '';

            if (editItems.length === 0) {
                emptyMsg.classList.remove('d-none');
            } else {
                emptyMsg.classList.add('d-none');
                editItems.forEach((item, idx) => {
                    const lineTotal = item.price * item.qty;
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td>
                            <input type="hidden" name="items[${idx}][id]" value="${item.id}">
                            <div class="fw-semibold text-dark">${item.name}</div>
                            <small class="text-muted">${item.number}</small>
                        </td>
                        <td class="text-end">PKR ${Math.round(item.price).toLocaleString('en-PK')}</td>
                        <td class="text-center">
                            <input type="number" min="1" name="items[${idx}][qty]" value="${item.qty}" class="form-control form-control-sm text-center" onchange="updateEditQty(${idx}, this.value)">
                        </td>
                        <td class="text-end fw-bold">PKR ${Math.round(lineTotal).toLocaleString('en-PK')}</td>
                        <td class="text-end">
                            <button type="button" class="btn btn-outline-danger btn-sm rounded-2 px-2 py-0" onclick="removeEditItem(${idx})">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    `;
                    tbody.appendChild(tr);
                });
            }

            recalcEditTotals();
        }

        function recalcEditTotals() {
            const partsTotal = editItems.reduce((sum, item) => sum + (item.price * item.qty), 0);
            const labor = Math.max(0, parseFloat(document.getElementById('labor_fee').value || '0'));
            const discount = Math.max(0, parseFloat(document.getElementById('discount').value || '0'));
            const grandTotal = Math.max(0, partsTotal + labor - discount + fbrFee);

            document.getElementById('editPartsTotal').textContent = 'PKR ' + Math.round(partsTotal).toLocaleString('en-PK');
            document.getElementById('editLaborDisplay').textContent = 'PKR ' + Math.round(labor).toLocaleString('en-PK');
            document.getElementById('editGrandTotal').textContent = 'PKR ' + Math.round(grandTotal).toLocaleString('en-PK');

            if (document.getElementById('customer_type').value === 'walkin') {
                document.getElementById('cash_received').value = Math.round(grandTotal);
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            renderEditItems();
            toggleEditCustomerType();
        });
    </script>
@endpush
