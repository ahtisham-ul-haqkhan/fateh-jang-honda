<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerTransaction;
use App\Services\CustomerLedgerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerLedgerController extends Controller
{
    public function __construct(
        protected CustomerLedgerService $ledgerService
    ) {}

    /**
     * Display all customers with their live debit, credit, and net balance.
     */
    public function index(): View
    {
        $customers = $this->ledgerService->getCustomersWithBalances();

        return view('customer_ledger.index', compact('customers'));
    }

    /**
     * Display the full all-time debit/credit khata for a single customer.
     */
    public function show(Customer $customer): View
    {
        $ledger = $this->ledgerService->getCustomerLedger($customer);
        $bikeModels = $this->ledgerService->getActiveBikeModels();

        return view('customer_ledger.show', [
            'customer' => $customer,
            'bikeModels' => $bikeModels,
            'transactions' => $ledger['transactions'],
            'totalCredit' => $ledger['total_credit'],
            'totalDebit' => $ledger['total_debit'],
            'netBalance' => $ledger['net_balance'],
        ]);
    }

    /**
     * Store an advance/payment received (credit) or cash refund (refund) for a customer.
     */
    public function storeTransaction(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $request->validate([
            'transaction_date' => ['required', 'date'],
            'type' => ['required', 'in:credit,refund'],
            'bike_model_id' => ['required', 'exists:bike_models,id'],
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_method' => ['nullable', 'string', 'max:40'],
            'reference_no' => ['nullable', 'string', 'max:80'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $this->ledgerService->addTransaction($customer, $validated, $request->user()?->id);

        $msg = $validated['type'] === 'credit'
            ? 'Payment / Advance received recorded in customer khata.'
            : 'Cash refund recorded in customer khata.';

        return redirect()
            ->route('customer-ledger.show', $customer)
            ->with('success', $msg);
    }

    /**
     * Delete a standalone ledger transaction (Super Admin only).
     */
    public function destroyTransaction(CustomerTransaction $transaction): RedirectResponse
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403);

        $customerId = $transaction->customer_id;

        if ($transaction->bike_sale_id) {
            return redirect()
                ->route('customer-ledger.show', $customerId)
                ->with('warning', 'This entry is linked to a Bike Sale. Delete it from Bike Sales if needed.');
        }

        $this->ledgerService->deleteTransaction($transaction);

        return redirect()
            ->route('customer-ledger.show', $customerId)
            ->with('success', 'Transaction removed from khata.');
    }
}
