<?php

namespace App\Http\Controllers;

use App\Models\BikeModel;
use App\Models\Customer;
use App\Models\PosCustomerTransaction;
use App\Models\PosSale;
use App\Models\PosSaleItem;
use App\Models\SparePart;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PosController extends Controller
{
    /**
     * Display the standalone POS screen with all active spare parts and mechanics.
     */
    public function index(): View
    {
        $parts = SparePart::query()
            ->with('bikeModel')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $bikeModels = BikeModel::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $mechanics = User::query()
            ->where('is_active', true)
            ->whereHas('role', fn ($q) => $q->where('slug', 'mechanic')->where('is_active', true))
            ->orderBy('name')
            ->get();

        $customers = Customer::query()
            ->where('is_active', true)
            ->withSum(['posTransactions as pos_credit_sum' => fn ($q) => $q->where('type', 'credit')], 'amount')
            ->withSum(['posTransactions as pos_debit_sum' => fn ($q) => $q->where('type', 'debit')], 'amount')
            ->orderBy('name')
            ->get()
            ->map(function (Customer $customer) {
                $credit = (float) ($customer->pos_credit_sum ?? 0);
                $debit = (float) ($customer->pos_debit_sum ?? 0);
                $customer->setAttribute('pos_net_balance', round($credit - $debit, 2));

                return $customer;
            });

        $categories = $parts->pluck('category')->filter()->unique()->sort()->values();

        return view('pos.index', compact('parts', 'bikeModels', 'mechanics', 'customers', 'categories'));
    }

    /**
     * Process POS checkout: create pos_sales & pos_sale_items, deduct spare_parts stock.
     */
    public function checkout(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'items' => ['nullable', 'array'],
            'items.*.id' => ['required', 'integer', 'exists:spare_parts,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'customer_type' => ['required', 'in:walkin,registered'],
            'customer_id' => ['nullable', 'required_if:customer_type,registered', 'exists:customers,id'],
            'walkin_name' => ['nullable', 'string', 'max:150'],
            'mechanic_id' => ['nullable', 'exists:users,id'],
            'labor_fee' => ['nullable', 'numeric', 'min:0'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'cash_received' => ['nullable', 'numeric', 'min:0'],
        ]);

        $itemsInput = $validated['items'] ?? [];
        $laborFee = round((float) ($validated['labor_fee'] ?? 0), 2);
        $discount = round((float) ($validated['discount'] ?? 0), 2);

        if (count($itemsInput) === 0 && $laborFee <= 0) {
            throw ValidationException::withMessages([
                'items' => ['Please add at least one part or mechanic mazdoori to the bill.'],
            ]);
        }

        $result = DB::transaction(function () use ($validated, $itemsInput, $laborFee, $discount, $request) {
            $customerName = 'Walk In Customer';
            $customerId = null;

            if ($validated['customer_type'] === 'registered' && ! empty($validated['customer_id'])) {
                $customer = Customer::findOrFail($validated['customer_id']);
                $customerId = $customer->id;
                $customerName = $customer->name;
            } elseif (filled($validated['walkin_name'] ?? null)) {
                $customerName = trim((string) $validated['walkin_name']);
            }

            $partIds = collect($itemsInput)->pluck('id')->unique()->values();
            $parts = SparePart::query()
                ->whereIn('id', $partIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $preparedItems = [];
            $itemsGrossTotal = 0.0;
            $totalTax = 0.0;
            $totalExTax = 0.0;
            $updatedStocks = [];

            foreach ($itemsInput as $row) {
                $part = $parts->get((int) $row['id']);
                $qty = (int) $row['qty'];

                if (! $part || ! $part->is_active) {
                    throw ValidationException::withMessages([
                        'items' => ['One of the selected spare parts is unavailable.'],
                    ]);
                }
                //   if ($part->stock_qty < $qty) {
                //                     throw ValidationException::withMessages([
                //                         'items' => ["Insufficient stock for {$part->name} (available: {$part->stock_qty})."],
                //                     ]);
                //                 }
                $unitPrice = (float) $part->unit_price;
                $gstPct = (float) ($part->gst_percentage ?? 0);
                $lineTotal = round($unitPrice * $qty, 2);
                $taxAmount = $gstPct > 0
                    ? round($lineTotal - ($lineTotal / (1 + ($gstPct / 100))), 2)
                    : 0.0;
                $exTax = round($lineTotal - $taxAmount, 2);

                $itemsGrossTotal += $lineTotal;
                $totalTax += $taxAmount;
                $totalExTax += $exTax;

                $newStock = $part->stock_qty - $qty;
                $part->decrement('stock_qty', $qty);
                $updatedStocks[$part->id] = $newStock;

                $preparedItems[] = [
                    'spare_part_id' => $part->id,
                    'part_number' => $part->part_number,
                    'part_name' => $part->name,
                    'unit_price' => $unitPrice,
                    'gst_percentage' => $gstPct,
                    'tax_amount' => $taxAmount,
                    'quantity' => $qty,
                    'line_total' => $lineTotal,
                ];
            }

            $fbrPosFee = 1.00;
            $subtotalExTax = round($totalExTax + $laborFee, 2);
            $grandTotal = max(0, round($itemsGrossTotal + $laborFee - $discount + $fbrPosFee, 2));

            $cashReceived = $validated['customer_type'] === 'registered' && array_key_exists('cash_received', $validated) && $validated['cash_received'] !== null
                ? round((float) $validated['cash_received'], 2)
                : $grandTotal;
            $changeReturn = max(0, round($cashReceived - $grandTotal, 2));

            $invoiceNumber = $this->generateInvoiceNumber();
            $fbrInvoiceNo = '194385' . strtoupper(Str::random(10));

            $sale = PosSale::create([
                'invoice_number' => $invoiceNumber,
                'fbr_invoice_no' => $fbrInvoiceNo,
                'customer_type' => $validated['customer_type'],
                'customer_id' => $customerId,
                'customer_name' => $customerName,
                'mechanic_id' => ! empty($validated['mechanic_id']) ? (int) $validated['mechanic_id'] : null,
                'labor_fee' => $laborFee,
                'subtotal' => $subtotalExTax,
                'tax_total' => round($totalTax, 2),
                'fbr_pos_fee' => $fbrPosFee,
                'discount' => $discount,
                'grand_total' => $grandTotal,
                'cash_received' => $cashReceived,
                'change_return' => $changeReturn,
                'sold_at' => now(),
                'created_by' => $request->user()?->id,
            ]);

            foreach ($preparedItems as $itemData) {
                $sale->items()->create($itemData);
            }

            $updatedCustomerBalance = null;
            if ($validated['customer_type'] === 'registered' && $customerId !== null) {
                $txDate = now('Asia/Karachi')->toDateString();

                if ($grandTotal > 0) {
                    PosCustomerTransaction::create([
                        'customer_id' => $customerId,
                        'pos_sale_id' => $sale->id,
                        'transaction_date' => $txDate,
                        'type' => 'debit',
                        'amount' => $grandTotal,
                        'notes' => "POS Bill #{$sale->invoice_number}",
                        'created_by' => $request->user()?->id,
                    ]);
                }

                if ($cashReceived > 0) {
                    PosCustomerTransaction::create([
                        'customer_id' => $customerId,
                        'pos_sale_id' => $sale->id,
                        'transaction_date' => $txDate,
                        'type' => 'credit',
                        'amount' => $cashReceived,
                        'payment_method' => 'Cash',
                        'notes' => "Cash Received on POS Bill #{$sale->invoice_number}",
                        'created_by' => $request->user()?->id,
                    ]);
                }

                $creditSum = (float) PosCustomerTransaction::where('customer_id', $customerId)->where('type', 'credit')->sum('amount');
                $debitSum = (float) PosCustomerTransaction::where('customer_id', $customerId)->where('type', 'debit')->sum('amount');
                $updatedCustomerBalance = round($creditSum - $debitSum, 2);
            }

            return [
                'sale' => $sale,
                'updated_stocks' => $updatedStocks,
                'customer_id' => $customerId,
                'customer_balance' => $updatedCustomerBalance,
            ];
        });

        /** @var PosSale $sale */
        $sale = $result['sale'];

        return response()->json([
            'success' => true,
            'message' => "Invoice {$sale->invoice_number} saved successfully.",
            'sale_id' => $sale->id,
            'invoice_number' => $sale->invoice_number,
            'grand_total' => (float) $sale->grand_total,
            'receipt_url' => route('pos.receipt', $sale),
            'updated_stocks' => $result['updated_stocks'],
            'customer_id' => $result['customer_id'],
            'customer_balance' => $result['customer_balance'],
        ]);
    }

    /**
     * List all POS sales with a receipt button on each row.
     */
    public function sales(): View
    {
        $sales = PosSale::query()
            ->with(['customer', 'mechanic', 'creator'])
            ->withCount('items')
            ->latest('sold_at')
            ->latest('id')
            ->get();

        return view('pos.sales', compact('sales'));
    }

    /**
     * Render printable 80mm thermal POS receipt.
     */
    public function receipt(PosSale $posSale): View
    {
        $posSale->load(['items', 'customer', 'mechanic', 'creator']);

        return view('pos.receipt', ['sale' => $posSale]);
    }

    /**
     * Show the form to edit an existing POS invoice (Super Admin only).
     */
    public function edit(PosSale $posSale): View
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403);

        $posSale->load(['items', 'customer', 'mechanic']);

        $parts = SparePart::query()
            ->with('bikeModel')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $mechanics = User::query()
            ->where('is_active', true)
            ->whereHas('role', fn ($q) => $q->where('slug', 'mechanic')->where('is_active', true))
            ->orderBy('name')
            ->get();

        $customers = Customer::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('pos.edit', [
            'sale' => $posSale,
            'parts' => $parts,
            'mechanics' => $mechanics,
            'customers' => $customers,
        ]);
    }

    /**
     * Update an existing POS invoice, resyncing spare_parts stock & POS Udhar (Super Admin only).
     */
    public function update(Request $request, PosSale $posSale): RedirectResponse
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403);

        $validated = $request->validate([
            'items' => ['nullable', 'array'],
            'items.*.id' => ['required', 'integer', 'exists:spare_parts,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'customer_type' => ['required', 'in:walkin,registered'],
            'customer_id' => ['nullable', 'required_if:customer_type,registered', 'exists:customers,id'],
            'walkin_name' => ['nullable', 'string', 'max:150'],
            'mechanic_id' => ['nullable', 'exists:users,id'],
            'labor_fee' => ['nullable', 'numeric', 'min:0'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'cash_received' => ['nullable', 'numeric', 'min:0'],
        ]);

        $itemsInput = collect($validated['items'] ?? [])
            ->groupBy('id')
            ->map(fn ($rows, $partId) => [
                'id' => (int) $partId,
                'qty' => (int) $rows->sum('qty'),
            ])
            ->values()
            ->all();

        $laborFee = round((float) ($validated['labor_fee'] ?? 0), 2);
        $discount = round((float) ($validated['discount'] ?? 0), 2);

        if (count($itemsInput) === 0 && $laborFee <= 0) {
            return back()
                ->withInput()
                ->withErrors(['items' => 'Please keep at least one part or mechanic mazdoori on the invoice.']);
        }

        DB::transaction(function () use ($posSale, $validated, $itemsInput, $laborFee, $discount, $request) {
            $posSale->load('items');

            // 1. Revert stock for old items
            foreach ($posSale->items as $oldItem) {
                if ($oldItem->spare_part_id) {
                    SparePart::where('id', $oldItem->spare_part_id)
                        ->increment('stock_qty', (int) $oldItem->quantity);
                }
            }

            // 2. Remove old items and old POS Udhar transactions for this invoice
            $posSale->items()->delete();
            PosCustomerTransaction::where('pos_sale_id', $posSale->id)->delete();

            // 3. Resolve customer
            $customerName = 'Walk In Customer';
            $customerId = null;
            if ($validated['customer_type'] === 'registered' && ! empty($validated['customer_id'])) {
                $customer = Customer::findOrFail($validated['customer_id']);
                $customerId = $customer->id;
                $customerName = $customer->name;
            } elseif (filled($validated['walkin_name'] ?? null)) {
                $customerName = trim((string) $validated['walkin_name']);
            }

            // 4. Lock and deduct new item quantities
            $partIds = collect($itemsInput)->pluck('id')->unique()->values();
            $parts = SparePart::query()
                ->whereIn('id', $partIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $preparedItems = [];
            $itemsGrossTotal = 0.0;
            $totalTax = 0.0;
            $totalExTax = 0.0;

            foreach ($itemsInput as $row) {
                $part = $parts->get((int) $row['id']);
                if (! $part) {
                    continue;
                }
                $qty = (int) $row['qty'];
                $unitPrice = (float) $part->unit_price;
                $gstPct = (float) ($part->gst_percentage ?? 0);
                $lineTotal = round($unitPrice * $qty, 2);
                $taxAmount = $gstPct > 0
                    ? round($lineTotal - ($lineTotal / (1 + ($gstPct / 100))), 2)
                    : 0.0;
                $exTax = round($lineTotal - $taxAmount, 2);

                $itemsGrossTotal += $lineTotal;
                $totalTax += $taxAmount;
                $totalExTax += $exTax;

                $part->decrement('stock_qty', $qty);

                $preparedItems[] = [
                    'spare_part_id' => $part->id,
                    'part_number' => $part->part_number,
                    'part_name' => $part->name,
                    'unit_price' => $unitPrice,
                    'gst_percentage' => $gstPct,
                    'tax_amount' => $taxAmount,
                    'quantity' => $qty,
                    'line_total' => $lineTotal,
                ];
            }

            $fbrPosFee = (float) ($posSale->fbr_pos_fee ?? 1.00);
            $subtotalExTax = round($totalExTax + $laborFee, 2);
            $grandTotal = max(0, round($itemsGrossTotal + $laborFee - $discount + $fbrPosFee, 2));

            $cashReceived = $validated['customer_type'] === 'registered' && array_key_exists('cash_received', $validated) && $validated['cash_received'] !== null
                ? round((float) $validated['cash_received'], 2)
                : $grandTotal;
            $changeReturn = max(0, round($cashReceived - $grandTotal, 2));

            $posSale->update([
                'customer_type' => $validated['customer_type'],
                'customer_id' => $customerId,
                'customer_name' => $customerName,
                'mechanic_id' => ! empty($validated['mechanic_id']) ? (int) $validated['mechanic_id'] : null,
                'labor_fee' => $laborFee,
                'subtotal' => $subtotalExTax,
                'tax_total' => round($totalTax, 2),
                'discount' => $discount,
                'grand_total' => $grandTotal,
                'cash_received' => $cashReceived,
                'change_return' => $changeReturn,
            ]);

            foreach ($preparedItems as $itemData) {
                $posSale->items()->create($itemData);
            }

            if ($validated['customer_type'] === 'registered' && $customerId !== null) {
                $txDate = $posSale->sold_at->timezone('Asia/Karachi')->toDateString();

                if ($grandTotal > 0) {
                    PosCustomerTransaction::create([
                        'customer_id' => $customerId,
                        'pos_sale_id' => $posSale->id,
                        'transaction_date' => $txDate,
                        'type' => 'debit',
                        'amount' => $grandTotal,
                        'notes' => "POS Bill #{$posSale->invoice_number}",
                        'created_by' => $request->user()?->id,
                    ]);
                }

                if ($cashReceived > 0) {
                    PosCustomerTransaction::create([
                        'customer_id' => $customerId,
                        'pos_sale_id' => $posSale->id,
                        'transaction_date' => $txDate,
                        'type' => 'credit',
                        'amount' => $cashReceived,
                        'payment_method' => 'Cash',
                        'notes' => "Cash Received on POS Bill #{$posSale->invoice_number}",
                        'created_by' => $request->user()?->id,
                    ]);
                }
            }
        });

        return redirect()
            ->route('pos.sales')
            ->with('success', "POS Invoice #{$posSale->invoice_number} updated and stock/udhar synced.");
    }

    private function generateInvoiceNumber(): string
    {
        $lastId = (int) PosSale::withTrashed()->max('id');
        $next = $lastId + 1;

        do {
            $candidate = sprintf('%04d', $next);
            $exists = PosSale::withTrashed()->where('invoice_number', $candidate)->exists();
            $next++;
        } while ($exists);

        return $candidate;
    }
}
