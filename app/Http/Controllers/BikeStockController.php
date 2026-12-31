<?php

namespace App\Http\Controllers;

use App\Models\BikeModel;
use App\Models\BikeStockEntry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BikeStockController extends Controller
{
    /**
     * Display live bike stock by model and stock allocation history.
     */
    public function index(): View
    {
        $bikeModels = BikeModel::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $totalUnits = (int) $bikeModels->sum('stock_qty');

        $entries = BikeStockEntry::query()
            ->with('bikeModel')
            ->latest('allocation_date')
            ->latest('id')
            ->get();

        return view('bike_stock.index', compact('bikeModels', 'totalUnits', 'entries'));
    }

    /**
     * Show the form to add motorcycle stock to showroom inventory.
     */
    public function create(): View
    {
        $bikeModels = BikeModel::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('bike_stock.create', compact('bikeModels'));
    }

    /**
     * Store a new bike stock entry and increment the model's stock_qty.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bike_model_id' => ['required', 'exists:bike_models,id'],
            'allocation_date' => ['required', 'date'],
            'quantity' => ['required', 'integer', 'min:1'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'sale_price' => ['required', 'numeric', 'min:0'],
            'gst_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'remarks' => ['nullable', 'string', 'max:255'],
        ]);

        $entry = DB::transaction(function () use ($validated, $request) {
            $purchasePrice = (float) $validated['purchase_price'];
            $gstPct = (float) $validated['gst_percentage'];
            $gstAmount = round(($purchasePrice * $gstPct) / 100, 2);

            $entry = BikeStockEntry::create([
                'bike_model_id' => (int) $validated['bike_model_id'],
                'allocation_date' => $validated['allocation_date'],
                'quantity' => (int) $validated['quantity'],
                'purchase_price' => $purchasePrice,
                'sale_price' => (float) $validated['sale_price'],
                'gst_percentage' => $gstPct,
                'gst_amount' => $gstAmount,
                'remarks' => filled($validated['remarks'] ?? null) ? trim((string) $validated['remarks']) : null,
                'created_by' => $request->user()?->id,
            ]);

            $model = BikeModel::findOrFail($entry->bike_model_id);
            $model->increment('stock_qty', $entry->quantity);

            if ((float) $entry->sale_price > 0) {
                $model->update(['price' => $entry->sale_price]);
            }

            return $entry;
        });

        return redirect()
            ->route('bike-stock.index')
            ->with('success', "Bike stock (+{$entry->quantity} units) added successfully.");
    }

    /**
     * Soft delete a bike stock entry and revert the model's stock_qty.
     */
    public function destroy(BikeStockEntry $bikeStock): RedirectResponse
    {
        DB::transaction(function () use ($bikeStock) {
            if ($bikeStock->bike_model_id) {
                BikeModel::where('id', $bikeStock->bike_model_id)
                    ->decrement('stock_qty', (int) $bikeStock->quantity);
            }
            $bikeStock->delete();
        });

        return redirect()
            ->route('bike-stock.index')
            ->with('success', 'Bike stock entry deleted and quantity reverted.');
    }
}
