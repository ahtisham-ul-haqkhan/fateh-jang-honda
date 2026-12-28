<?php

namespace App\Http\Controllers;

use App\Models\BikeSale;
use App\Services\BikeSaleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BikeSaleController extends Controller
{
    public function __construct(
        protected BikeSaleService $bikeSaleService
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
     * Show the form for recording a new bike sale.
     */
    public function create(): View
    {
        $customers = $this->bikeSaleService->getActiveCustomers();
        $bikeModels = $this->bikeSaleService->getActiveBikeModels();
        $nextSalesNumber = $this->bikeSaleService->generateSalesNumber();

        return view('bike_sales.create', compact('customers', 'bikeModels', 'nextSalesNumber'));
    }

    /**
     * Store a newly recorded bike sale and update customer ledger.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sales_number' => ['nullable', 'string', 'max:50', 'unique:bike_sales,sales_number'],
            'manual_invoice_no' => ['nullable', 'string', 'max:80'],
            'customer_id' => ['required', 'exists:customers,id'],
            'bike_model_id' => ['required', 'exists:bike_models,id'],
            'sale_date' => ['required', 'date'],
            'sale_amount' => ['required', 'numeric', 'min:1'],
            'initial_payment' => ['nullable', 'numeric', 'min:0'],
            'payment_method' => ['nullable', 'string', 'max:40'],
            'chassis_no' => ['nullable', 'string', 'max:80'],
            'engine_no' => ['nullable', 'string', 'max:80'],
            'color' => ['nullable', 'string', 'max:40'],
            'notes' => ['nullable', 'string', 'max:255'],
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
