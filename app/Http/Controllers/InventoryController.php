<?php

namespace App\Http\Controllers;

use App\Models\PartStockEntry;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService
    ) {}

    /**
     * Display a listing of stock allocation entries.
     */
    public function index(): View
    {
        $entries = $this->inventoryService->listStockEntries();

        return view('inventory.index', compact('entries'));
    }

    /**
     * Show the form for adding stock and setting GST/purchase/sale prices.
     */
    public function create(): View
    {
        $parts = $this->inventoryService->getActiveParts();

        return view('inventory.create', compact('parts'));
    }

    /**
     * Store a new stock entry and update spare part stock & POS sale price.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'spare_part_id' => ['required', 'exists:spare_parts,id'],
            'allocation_date' => ['required', 'date'],
            'quantity' => ['required', 'integer', 'min:1'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'sale_price' => ['required', 'numeric', 'min:0'],
            'gst_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'remarks' => ['nullable', 'string', 'max:255'],
        ]);

        $entry = $this->inventoryService->addStock($validated, $request->user()?->id);

        return redirect()
            ->route('inventory.index')
            ->with('success', "Stock (+{$entry->quantity}) added and POS sale rate updated.");
    }

    /**
     * Show the form for editing a stock entry (Super Admin only).
     */
    public function edit(PartStockEntry $inventory): View
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403);

        $inventory->load('sparePart.bikeModel');

        return view('inventory.edit', compact('inventory'));
    }

    /**
     * Update a stock entry (Super Admin only).
     */
    public function update(Request $request, PartStockEntry $inventory): RedirectResponse
    {
        abort_unless($request->user()?->isSuperAdmin(), 403);

        $validated = $request->validate([
            'allocation_date' => ['required', 'date'],
            'quantity' => ['required', 'integer', 'min:1'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'sale_price' => ['required', 'numeric', 'min:0'],
            'gst_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'remarks' => ['nullable', 'string', 'max:255'],
        ]);

        $this->inventoryService->updateStockEntry($inventory, $validated);

        return redirect()
            ->route('inventory.index')
            ->with('success', 'Stock entry updated and POS rate synced.');
    }

    /**
     * Soft delete a stock entry and revert stock quantity (Super Admin only).
     */
    public function destroy(PartStockEntry $inventory): RedirectResponse
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403);

        $this->inventoryService->deleteStockEntry($inventory);

        return redirect()
            ->route('inventory.index')
            ->with('success', 'Stock entry deleted and stock reverted.');
    }
}
