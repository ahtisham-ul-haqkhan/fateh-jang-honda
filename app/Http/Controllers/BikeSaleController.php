<?php

namespace App\Http\Controllers;

use App\Models\BikeSale;
use App\Services\BikeSaleService;
use App\Services\CustomerLedgerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BikeSaleController extends Controller
{
    public function __construct(
        protected BikeSaleService $bikeSaleService,
        protected CustomerLedgerService $ledgerService
    ) {}

    /**
     * Display a listing of bike sales.
     */
    public function index(): View
    {
        $sales = $this->bikeSaleService->listSales();

        return view('bike_sales.index', compact('sales'));
    }

    /**
     * Show the unified screen for Bike Sale, Advance, Payment Received, or Refund.
     */
    public function create(Request $request): View
    {
        $customers = $this->bikeSaleService->getActiveCustomers();
        $bikeModels = $this->bikeSaleService->getActiveBikeModels();
        $nextSalesNumber = $this->bikeSaleService->generateSalesNumber();
        $defaultMode = (string) $request->query('mode', 'sale');
        if (! in_array($defaultMode, ['sale', 'advance', 'payment', 'refund'], true)) {
            $defaultMode = 'sale';
        }

        return view('bike_sales.create', compact('customers', 'bikeModels', 'nextSalesNumber', 'defaultMode'));
    }

    /**
     * Store a Bike Sale OR a Customer Khata transaction (Advance / Payment / Refund).
     */
    public function store(Request $request): RedirectResponse
    {
        $entryMode = (string) $request->input('entry_mode', 'sale');

        if (in_array($entryMode, ['advance', 'payment', 'refund'], true)) {
            $validated = $request->validate([
                'customer_id' => ['required', 'exists:customers,id'],
                'bike_model_id' => ['required', 'exists:bike_models,id'],
                'sale_date' => ['required', 'date'],
                'sale_amount' => ['required', 'numeric', 'min:1', 'max:900000'],
                'payment_method' => ['nullable', 'string', 'max:40'],
                'manual_invoice_no' => ['nullable', 'string', 'max:80'],
                'notes' => ['nullable', 'string', 'max:255'],
            ], [
                'sale_amount.max' => 'Amount cannot exceed PKR 900,000 (9 Lakh).',
            ]);

            $customer = $this->bikeSaleService->getActiveCustomers()->firstWhere('id', (int) $validated['customer_id']);

            $defaultNote = match ($entryMode) {
                'advance' => 'Booking Advance Received',
                'payment' => 'Customer Payment Received',
                'refund' => 'Cash Refund Returned to Customer',
            };

            $this->ledgerService->addTransaction($customer, [
                'bike_model_id' => $validated['bike_model_id'],
                'transaction_date' => $validated['sale_date'],
                'type' => $entryMode === 'refund' ? 'refund' : 'credit',
                'amount' => $validated['sale_amount'],
                'payment_method' => $validated['payment_method'] ?? 'Cash',
                'reference_no' => $entryMode === 'refund' ? null : ($validated['manual_invoice_no'] ?? null),
                'notes' => filled($validated['notes'] ?? null) ? $validated['notes'] : $defaultNote,
            ], $request->user()?->id);

            return redirect()
                ->route('customer-ledger.show', $customer->id)
                ->with('success', "{$defaultNote} posted to {$customer->name}'s khata.");
        }

        $validated = $request->validate([
            'sales_number' => ['nullable', 'string', 'max:50', 'unique:bike_sales,sales_number'],
            'manual_invoice_no' => ['nullable', 'string', 'max:80'],
            'customer_id' => ['required', 'exists:customers,id'],
            'bike_model_id' => ['required', 'exists:bike_models,id'],
            'sale_date' => ['required', 'date'],
            'sale_amount' => ['required', 'numeric', 'min:1', 'max:900000'],
            'initial_payment' => ['nullable', 'numeric', 'min:0', 'max:900000'],
            'payment_method' => ['nullable', 'string', 'max:40'],
            'chassis_no' => ['nullable', 'string', 'max:80'],
            'engine_no' => ['nullable', 'string', 'max:80'],
            'color' => ['nullable', 'string', 'max:40'],
            'notes' => ['nullable', 'string', 'max:255'],
        ], [
            'sale_amount.max' => 'Amount cannot exceed PKR 900,000 (9 Lakh).',
            'initial_payment.max' => 'Initial payment cannot exceed PKR 900,000 (9 Lakh).',
        ]);

        $sale = $this->bikeSaleService->createSale($validated, $request->user()?->id);

        return redirect()
            ->route('customer-ledger.show', $sale->customer_id)
            ->with('success', "Bike sale {$sale->sales_number} recorded and posted to customer khata.");
    }

    /**
     * Soft delete a bike sale and its linked ledger transactions.
     */
    public function destroy(BikeSale $bikeSale): RedirectResponse
    {
        $this->bikeSaleService->deleteSale($bikeSale);

        return redirect()
            ->route('bike-sales.index')
            ->with('success', 'Bike sale deleted successfully.');
    }
}
