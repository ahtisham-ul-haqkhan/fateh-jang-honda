@extends('layouts.app')

@section('title', 'POS Udhar: ' . $customer->name . ' — Fateh Jang Honda')
@section('page-title', 'POS Udhar: ' . $customer->name)
@section('page-subtitle', $customer->phone . ($customer->cnic ? ' • CNIC: ' . $customer->cnic : ''))

@section('page-actions')
    <a href="{{ route('pos.udhar.index') }}" class="btn btn-light border btn-sm rounded-2 px-3 py-1 fw-semibold" style="font-size: 0.76rem;">
        <i class="bi bi-arrow-left me-1"></i> All POS Udhar
    </a>
@endsection

@section('content')
    <!-- Summary KPIs -->
    <div class="row g-2 g-md-3 mb-3">
        <div class="col-12 col-md-4">
            <div class="vip-card p-3 h-100">
                <span class="text-muted fw-semibold" style="font-size: 0.74rem;">Total POS Billed</span>
                <div class="h4 fw-bold text-danger mb-0 mt-1">PKR {{ number_format($totalDebit, 2) }}</div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="vip-card p-3 h-100">
                <span class="text-muted fw-semibold" style="font-size: 0.74rem;">Total Cash Paid</span>
                <div class="h4 fw-bold text-success mb-0 mt-1">PKR {{ number_format($totalCredit, 2) }}</div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="vip-card p-3 h-100">
                <span class="text-muted fw-semibold" style="font-size: 0.74rem;">Current POS Balance</span>
                @if ($netBalance < 0)
                    <div class="h4 fw-bold text-danger mb-0 mt-1">Udhar: PKR {{ number_format(abs($netBalance), 2) }}</div>
                @elseif ($netBalance > 0)
                    <div class="h4 fw-bold text-success mb-0 mt-1">Advance: PKR {{ number_format($netBalance, 2) }}</div>
                @else
                    <div class="h4 fw-bold text-secondary mb-0 mt-1">Settled (PKR 0)</div>
                @endif
            </div>
        </div>
    </div>

    <div class="row g-3">
        <!-- Receive Udhar Payment Form -->
        <div class="col-12 col-lg-4">
            <div class="vip-card p-3">
                <h3 class="h6 fw-bold mb-1">Receive POS Udhar Payment</h3>
                <p class="text-muted mb-3" style="font-size: 0.74rem;">Record cash received from {{ $customer->name }} towards POS Udhar.</p>

                <form action="{{ route('pos.udhar.store', $customer) }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label for="transaction_date" class="form-label fw-semibold small mb-1">Payment Date</label>
                        <input type="date" id="transaction_date" name="transaction_date" value="{{ old('transaction_date', now('Asia/Karachi')->toDateString()) }}" class="form-control form-control-sm @error('transaction_date') is-invalid @enderror" required>
                        @error('transaction_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-2">
                        <label for="amount" class="form-label fw-semibold small mb-1">Amount Received (PKR)</label>
                        <input type="number" step="0.01" min="1" id="amount" name="amount" value="{{ old('amount', $netBalance < 0 ? abs($netBalance) : '') }}" class="form-control form-control-sm @error('amount') is-invalid @enderror" required>
                        @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-2">
                        <label for="payment_method" class="form-label fw-semibold small mb-1">Payment Method</label>
                        <select id="payment_method" name="payment_method" class="form-select form-select-sm">
                            <option value="Cash">Cash</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                            <option value="Easypaisa / JazzCash">Easypaisa / JazzCash</option>
                            <option value="Cheque">Cheque</option>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label for="reference_no" class="form-label fw-semibold small mb-1">Reference # (Optional)</label>
                        <input type="text" id="reference_no" name="reference_no" value="{{ old('reference_no') }}" class="form-control form-control-sm" placeholder="Slip / Ref #">
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label fw-semibold small mb-1">Notes (Optional)</label>
                        <input type="text" id="notes" name="notes" value="{{ old('notes') }}" class="form-control form-control-sm" placeholder="POS Udhar recovery">
                    </div>

                    <button type="submit" class="btn btn-honda btn-sm w-100 rounded-2 fw-semibold py-2">
                        <i class="bi bi-check-circle me-1"></i> Record Payment
                    </button>
                </form>
            </div>
        </div>

        <!-- POS Udhar Chronological Ledger -->
        <div class="col-12 col-lg-8">
            <div class="vip-card overflow-hidden">
                <div class="p-3 border-bottom d-flex align-items-center justify-content-between">
                    <h3 class="h6 fw-bold mb-0">POS Udhar Ledger History</h3>
                    <span class="badge bg-light text-dark border">{{ $transactions->count() }} entries</span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Description</th>
                                <th class="text-end">Billed (Debit)</th>
                                <th class="text-end">Paid (Credit)</th>
                                <th class="text-end">Balance</th>
                                @if (auth()->user()?->isSuperAdmin())
                                    <th class="text-end">Action</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($transactions as $tx)
                                @php $bal = (float) $tx->running_balance; @endphp
                                <tr>
                                    <td class="text-muted">{{ $tx->transaction_date->format('d M Y') }}</td>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $tx->notes ?: ($tx->type === 'debit' ? 'POS Bill' : 'Cash Received') }}</div>
                                        @if ($tx->payment_method || $tx->reference_no)
                                            <small class="text-muted">
                                                {{ $tx->payment_method }}
                                                @if ($tx->reference_no) &bull; Ref: {{ $tx->reference_no }} @endif
                                            </small>
                                        @endif
                                    </td>
                                    <td class="text-end text-danger fw-semibold">
                                        {{ $tx->type === 'debit' ? 'PKR ' . number_format((float) $tx->amount, 2) : '—' }}
                                    </td>
                                    <td class="text-end text-success fw-semibold">
                                        {{ $tx->type === 'credit' ? 'PKR ' . number_format((float) $tx->amount, 2) : '—' }}
                                    </td>
                                    <td class="text-end fw-bold {{ $bal < 0 ? 'text-danger' : ($bal > 0 ? 'text-success' : 'text-secondary') }}">
                                        @if ($bal < 0)
                                            Udhar: {{ number_format(abs($bal), 2) }}
                                        @elseif ($bal > 0)
                                            Adv: {{ number_format($bal, 2) }}
                                        @else
                                            0.00
                                        @endif
                                    </td>
                                    @if (auth()->user()?->isSuperAdmin())
                                        <td class="text-end">
                                            @if (! $tx->pos_sale_id)
                                                <form action="{{ route('pos.udhar.destroy', $tx) }}" method="POST" class="d-inline" data-confirm="Delete this POS Udhar entry?">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-2 px-2 py-0">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-muted small">—</span>
                                            @endif
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth()->user()?->isSuperAdmin() ? 6 : 5 }}" class="text-center text-muted py-4">
                                        No POS Udhar transactions yet for this customer.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
