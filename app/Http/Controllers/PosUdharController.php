<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\PosCustomerTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PosUdharController extends Controller
{
    /**
     * List all active customers with their POS Udhar / Advance balances.
     */
    public function index(): View
    {
        $customers = Customer::query()
            ->where('is_active', true)
            ->withSum(['posTransactions as pos_credit_sum' => fn ($q) => $q->where('type', 'credit')], 'amount')
            ->withSum(['posTransactions as pos_debit_sum' => fn ($q) => $q->where('type', 'debit')], 'amount')
            ->orderBy('name')
            ->get()
            ->map(function (Customer $customer) {
                $credit = (float) ($customer->pos_credit_sum ?? 0);
                $debit = (float) ($customer->pos_debit_sum ?? 0);
                $customer->setAttribute('credit_sum', $credit);
                $customer->setAttribute('debit_sum', $debit);
                $customer->setAttribute('net_balance', round($credit - $debit, 2));

                return $customer;
            })
            ->sortBy('net_balance')
            ->values();

        $totalUdhar = (float) $customers->filter(fn ($c) => $c->net_balance < 0)->sum(fn ($c) => abs($c->net_balance));
        $totalAdvance = (float) $customers->filter(fn ($c) => $c->net_balance > 0)->sum('net_balance');

        $customers = $customers->filter(fn ($c) => $c->net_balance < 0)->values();

        return view('pos_udhar.index', compact('customers', 'totalUdhar', 'totalAdvance'));
    }

    /**
     * Show full chronological POS Udhar ledger for a single customer.
     */
    public function show(Customer $customer): View
    {
        $transactions = PosCustomerTransaction::query()
            ->with('posSale')
            ->where('customer_id', $customer->id)
            ->orderBy('transaction_date')
            ->orderBy('id')
            ->get();

        $running = 0.0;
        $totalCredit = 0.0;
        $totalDebit = 0.0;

        foreach ($transactions as $tx) {
            $amt = (float) $tx->amount;
            if ($tx->type === 'credit') {
                $running += $amt;
                $totalCredit += $amt;
            } else {
                $running -= $amt;
                $totalDebit += $amt;
            }
            $tx->setAttribute('running_balance', round($running, 2));
        }

        $transactions = $transactions->reverse()->values();
        $netBalance = round($totalCredit - $totalDebit, 2);

        return view('pos_udhar.show', compact(
            'customer',
            'transactions',
            'totalCredit',
            'totalDebit',
            'netBalance'
        ));
    }

    /**
     * Record a POS Udhar recovery / cash payment received from customer.
     */
    public function storePayment(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $request->validate([
            'transaction_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_method' => ['nullable', 'string', 'max:40'],
            'reference_no' => ['nullable', 'string', 'max:80'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        PosCustomerTransaction::create([
            'customer_id' => $customer->id,
            'transaction_date' => $validated['transaction_date'],
            'type' => 'credit',
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'] ?? 'Cash',
            'reference_no' => filled($validated['reference_no'] ?? null) ? trim((string) $validated['reference_no']) : null,
            'notes' => filled($validated['notes'] ?? null) ? trim((string) $validated['notes']) : 'POS Udhar Payment Received',
            'created_by' => $request->user()?->id,
        ]);

        return redirect()
            ->route('pos.udhar.show', $customer)
            ->with('success', 'POS Udhar payment recorded successfully.');
    }

    /**
     * Delete a standalone POS Udhar transaction (Super Admin only).
     */
    public function destroyTransaction(PosCustomerTransaction $transaction): RedirectResponse
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403);

        $customerId = $transaction->customer_id;

        if ($transaction->pos_sale_id) {
            return redirect()
                ->route('pos.udhar.show', $customerId)
                ->with('warning', 'This entry is linked to a POS Bill and cannot be deleted directly.');
        }

        $transaction->delete();

        return redirect()
            ->route('pos.udhar.show', $customerId)
            ->with('success', 'POS Udhar entry removed.');
    }
}
