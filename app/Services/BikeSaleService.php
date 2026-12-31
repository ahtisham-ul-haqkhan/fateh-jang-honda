<?php

namespace App\Services;

use App\Models\BikeModel;
use App\Models\BikeSale;
use App\Models\Customer;
use App\Models\CustomerTransaction;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class BikeSaleService
{
    /**
     * List all non-trashed bike sales with customer and bike model.
     *
     * @return Collection<int, BikeSale>
     */
    public function listSales(): Collection
    {
        return BikeSale::query()
            ->with(['customer', 'bikeModel'])
            ->latest('sale_date')
            ->latest('id')
            ->get();
    }

    /**
     * Generate the next sequential system sales number (e.g. SALE-2026-0001).
     */
    public function generateSalesNumber(): string
    {
        $year = date('Y');
        $lastId = (int) BikeSale::withTrashed()->max('id');
        $next = $lastId + 1;

        do {
            $candidate = sprintf('SALE-%s-%04d', $year, $next);
            $exists = BikeSale::withTrashed()->where('sales_number', $candidate)->exists();
            $next++;
        } while ($exists);

        return $candidate;
    }

    /**
     * Get active customers with their live net balance and related bike model IDs.
     *
     * @return Collection<int, Customer>
     */
    public function getActiveCustomers(): Collection
    {
        return Customer::query()
            ->where('is_active', true)
            ->with(['bikeSales:id,customer_id,bike_model_id', 'transactions:id,customer_id,bike_model_id'])
            ->withSum(['transactions as total_credit' => fn ($q) => $q->where('type', 'credit')], 'amount')
            ->withSum(['transactions as total_debit' => fn ($q) => $q->whereIn('type', ['debit', 'refund'])], 'amount')
            ->orderBy('name')
            ->get()
            ->map(function (Customer $customer) {
                $credit = (float) ($customer->total_credit ?? 0);
                $debit = (float) ($customer->total_debit ?? 0);
                $customer->setAttribute('net_balance', $credit - $debit);

                $modelIds = $customer->bikeSales->pluck('bike_model_id')
                    ->merge($customer->transactions->pluck('bike_model_id'))
                    ->filter()
                    ->unique()
                    ->values()
                    ->all();

                $customer->setAttribute('related_model_ids', $modelIds);

                return $customer;
            });
    }

    /**
     * Get active bike models for selection.
     *
     * @return Collection<int, BikeModel>
     */
    public function getActiveBikeModels(): Collection
    {
        return BikeModel::query()->where('is_active', true)->orderBy('name')->get();
    }

    /**
     * Record a bike sale and automatically post debit (and optional payment credit) to customer ledger.
     *
     * @param  array<string, mixed>  $data
     */
    public function createSale(array $data, ?int $userId = null): BikeSale
    {
        return DB::transaction(function () use ($data, $userId) {
            $salesNumber = filled($data['sales_number'] ?? null)
                ? strtoupper(trim((string) $data['sales_number']))
                : $this->generateSalesNumber();

            $sale = BikeSale::create([
                'sales_number' => $salesNumber,
                'manual_invoice_no' => filled($data['manual_invoice_no'] ?? null) ? trim((string) $data['manual_invoice_no']) : null,
                'customer_id' => (int) $data['customer_id'],
                'bike_model_id' => (int) $data['bike_model_id'],
                'sale_date' => $data['sale_date'],
                'sale_amount' => $data['sale_amount'],
                'chassis_no' => $data['chassis_no'] ?? null,
                'engine_no' => $data['engine_no'] ?? null,
                'color' => $data['color'] ?? null,
                'notes' => $data['notes'] ?? null,
                'created_by' => $userId,
            ]);

            $modelName = $sale->bikeModel?->name ?? 'Honda Bike';
            $ref = $sale->manual_invoice_no ? "{$sale->sales_number} / Diary: {$sale->manual_invoice_no}" : $sale->sales_number;

            // Debit entry for the bike sale amount
            CustomerTransaction::create([
                'customer_id' => $sale->customer_id,
                'bike_sale_id' => $sale->id,
                'bike_model_id' => $sale->bike_model_id,
                'transaction_date' => $sale->sale_date,
                'type' => 'debit',
                'amount' => $sale->sale_amount,
                'payment_method' => 'Bike Sale',
                'reference_no' => $ref,
                'notes' => "Bike Sold: {$modelName}",
                'created_by' => $userId,
            ]);

            // Optional immediate payment received at delivery
            $initialPayment = (float) ($data['initial_payment'] ?? 0);
            if ($initialPayment > 0) {
                CustomerTransaction::create([
                    'customer_id' => $sale->customer_id,
                    'bike_sale_id' => $sale->id,
                    'bike_model_id' => $sale->bike_model_id,
                    'transaction_date' => $sale->sale_date,
                    'type' => 'credit',
                    'amount' => $initialPayment,
                    'payment_method' => $data['payment_method'] ?? 'Cash',
                    'reference_no' => $ref,
                    'notes' => "Payment received on delivery ({$modelName})",
                    'created_by' => $userId,
                ]);
            }

            // Deduct 1 unit from showroom bike stock
            BikeModel::where('id', $sale->bike_model_id)->decrement('stock_qty', 1);

            return $sale;
        });
    }

    /**
     * Soft delete a bike sale and its linked ledger entries.
     */
    public function deleteSale(BikeSale $sale): void
    {
        DB::transaction(function () use ($sale) {
            if ($sale->bike_model_id) {
                BikeModel::where('id', $sale->bike_model_id)->increment('stock_qty', 1);
            }
            $sale->transactions()->delete();
            $sale->delete();
        });
    }
}
