<?php

namespace App\Http\Controllers;

use App\Models\BikeModel;
use App\Services\BikeModelService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BikeModelController extends Controller
{
    public function __construct(
        protected BikeModelService $bikeModelService
    ) {}

    /**
     * Display a listing of bike models.
     */
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'all');
        $bikeModels = $this->bikeModelService->listBikeModels($status);

        return view('bike_models.index', compact('bikeModels', 'status'));
    }

    /**
     * Show the form for creating a new bike model.
     */
    public function create(): View
    {
        return view('bike_models.create');
    }

    /**
     * Store a newly created bike model in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:bike_models,name'],
            'engine_cc' => ['nullable', 'string', 'max:30'],
            'price' => ['required', 'numeric', 'min:0'],
            'colors' => ['nullable', 'string', 'max:200'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $this->bikeModelService->createBikeModel([
            'name' => $validated['name'],
            'engine_cc' => $validated['engine_cc'] ?? null,
            'price' => $validated['price'],
            'colors' => $validated['colors'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ], $request->file('image'));

        return redirect()
            ->route('bike-models.index')
            ->with('success', 'Bike model created successfully.');
    }

    /**
     * Show the form for editing the specified bike model.
     */
    public function edit(BikeModel $bikeModel): View
    {
        return view('bike_models.edit', compact('bikeModel'));
    }

    /**
     * Update the specified bike model in storage.
     */
    public function update(Request $request, BikeModel $bikeModel): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('bike_models', 'name')->ignore($bikeModel->id)],
            'engine_cc' => ['nullable', 'string', 'max:30'],
            'price' => ['required', 'numeric', 'min:0'],
            'colors' => ['nullable', 'string', 'max:200'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $this->bikeModelService->updateBikeModel($bikeModel, [
            'name' => $validated['name'],
            'engine_cc' => $validated['engine_cc'] ?? null,
            'price' => $validated['price'],
            'colors' => $validated['colors'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ], $request->file('image'));

        return redirect()
            ->route('bike-models.index')
            ->with('success', 'Bike model updated successfully.');
    }

    /**
     * Soft delete the specified bike model.
     */
    public function destroy(BikeModel $bikeModel): RedirectResponse
    {
        $this->bikeModelService->deleteBikeModel($bikeModel);

        return redirect()
            ->route('bike-models.index')
            ->with('success', 'Bike model deleted successfully.');
    }
}
