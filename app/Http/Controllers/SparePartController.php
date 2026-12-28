<?php

namespace App\Http\Controllers;

use App\Models\SparePart;
use App\Services\SparePartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SparePartController extends Controller
{
    public function __construct(
        protected SparePartService $sparePartService
    ) {}

    /**
     * Display a listing of spare parts in the Parts Catalog.
     */
    public function index(Request $request): View
    {
        $bikeModelId = (string) $request->query('bike_model_id', 'all');
        $status = (string) $request->query('status', 'all');

        $spareParts = $this->sparePartService->listSpareParts($bikeModelId, $status);
        $bikeModels = $this->sparePartService->getActiveBikeModels();

        return view('spare_parts.index', compact('spareParts', 'bikeModels', 'bikeModelId', 'status'));
    }

    /**
     * Show the form for creating a new spare part.
     */
    public function create(): View
    {
        $bikeModels = $this->sparePartService->getActiveBikeModels();

        return view('spare_parts.create', compact('bikeModels'));
    }

    /**
     * Store a newly created spare part in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bike_model_id' => ['required', 'exists:bike_models,id'],
            'name' => ['required', 'string', 'max:150'],
            'part_number' => ['required', 'string', 'max:80', 'unique:spare_parts,part_number'],
            'category' => ['nullable', 'string', 'max:60'],
            'unit_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        $this->sparePartService->createSparePart([
            'bike_model_id' => $validated['bike_model_id'],
            'name' => $validated['name'],
            'part_number' => $validated['part_number'],
            'category' => $validated['category'] ?? null,
            'unit_price' => $validated['unit_price'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('spare-parts.index')
            ->with('success', 'Spare part added to catalog successfully.');
    }

    /**
     * Show the form for editing the specified spare part.
     */
    public function edit(SparePart $sparePart): View
    {
        $bikeModels = $this->sparePartService->getActiveBikeModels();

        return view('spare_parts.edit', compact('sparePart', 'bikeModels'));
    }

    /**
     * Update the specified spare part in storage.
     */
    public function update(Request $request, SparePart $sparePart): RedirectResponse
    {
        $validated = $request->validate([
            'bike_model_id' => ['required', 'exists:bike_models,id'],
            'name' => ['required', 'string', 'max:150'],
            'part_number' => ['required', 'string', 'max:80', Rule::unique('spare_parts', 'part_number')->ignore($sparePart->id)],
            'category' => ['nullable', 'string', 'max:60'],
            'unit_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        $this->sparePartService->updateSparePart($sparePart, [
            'bike_model_id' => $validated['bike_model_id'],
            'name' => $validated['name'],
            'part_number' => $validated['part_number'],
            'category' => $validated['category'] ?? null,
            'unit_price' => $validated['unit_price'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('spare-parts.index')
            ->with('success', 'Spare part updated successfully.');
    }

    /**
     * Soft delete the specified spare part.
     */
    public function destroy(SparePart $sparePart): RedirectResponse
    {
        $this->sparePartService->deleteSparePart($sparePart);

        return redirect()
            ->route('spare-parts.index')
            ->with('success', 'Spare part deleted successfully.');
    }
}
