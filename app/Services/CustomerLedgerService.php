<?php

namespace App\Services;

use App\Models\BikeModel;
use App\Models\Customer;
use App\Models\CustomerTransaction;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;

class CustomerLedgerService
{
    /**
     * List all active customers with their total credit, total debit, and net balance.
     * Net balance > 0 = Advance / Jama (Showroom holds customer's advance)
     * Net balance < 0 = Udhar / Receivable (Customer owes showroom)
     */
    public function getCustomersWithBalances(): Collection
    {
        return Customer::query()
            ->withSum(['transactions as total_credit' => fn ($q) => $q->where('type', 'credit')], 'amount')
            ->withSum(['transactions as total_debit' => fn ($q) => $q->whereIn('type', ['debit', 'refund'])], 'amount')
            ->orderBy('name')
            ->get()
            ->map(function (Customer $customer) {
                $credit = (float) ($customer->total_credit ?? 0);
                $debit = (float) ($customer->total_debit ?? 0);
                $customer->setAttribute('credit_sum', $credit);
                $customer->setAttribute('debit_sum', $debit);
                $customer->setAttribute('net_balance', $credit - $debit);

                return $customer;
            });
    }

    /**
     * Get chronological ledger entries with running balance for a specific customer.
     *
     * @return array{transactions: Collection<int, CustomerTransaction>, total_credit: float, total_debit: float, net_balance: float}
     */
    public function getCustomerLedger(Customer $customer): array
    {
        $transactions = CustomerTransaction::query()
            ->with(['bikeSale.bikeModel', 'bikeModel'])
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
            $tx->setAttribute('running_balance', $running);
        }

        return [
            'transactions' => $transactions->reverse()->values(),
            'total_credit' => $totalCredit,
            'total_debit' => $totalDebit,
            'net_balance' => $totalCredit - $totalDebit,
        ];
    }

    public function getActiveBikeModels(): EloquentCollection
    {
        return BikeModel::query()->where('is_active', true)->orderBy('name')->get();
    }

    /**
     * Record a credit (advance/payment received) or refund (cash returned) for a customer.
     *
     * @param  array<string, mixed>  $data
     */
    public function addTransaction(Customer $customer, array $data, ?int $userId = null): CustomerTransaction
    {
        return CustomerTransaction::create([
            'customer_id' => $customer->id,
            'bike_model_id' => filled($data['bike_model_id'] ?? null) ? (int) $data['bike_model_id'] : null,
            'transaction_date' => $data['transaction_date'],
            'type' => $data['type'], // 'credit' or 'refund'
            'amount' => $data['amount'],
            'payment_method' => $data['payment_method'] ?? 'Cash',
            'reference_no' => filled($data['reference_no'] ?? null) ? trim((string) $data['reference_no']) : null,
            'notes' => filled($data['notes'] ?? null) ? trim((string) $data['notes']) : null,
            'created_by' => $userId,
        ]);
    }

    /**
     * Soft delete a ledger transaction.
     */
    public function deleteTransaction(CustomerTransaction $transaction): void
    {
        $transaction->delete();
    }
}
