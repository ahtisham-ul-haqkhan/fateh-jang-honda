<?php

namespace App\Services;

use App\Models\BikeModel;
use App\Models\SparePart;
use Illuminate\Database\Eloquent\Collection;

class SparePartService
{
    /**
     * List non-trashed spare parts with bike model relation and optional filters.
     *
     * @return Collection<int, SparePart>
     */
    public function listSpareParts(?string $bikeModelId = null, ?string $status = 'all'): Collection
    {
        $query = SparePart::query()->with('bikeModel')->latest();

        if ($bikeModelId !== null && $bikeModelId !== '' && $bikeModelId !== 'all') {
            $query->where('bike_model_id', (int) $bikeModelId);
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        return $query->get();
    }

    /**
     * Get active bike models for dropdown selection.
     *
     * @return Collection<int, BikeModel>
     */
    public function getActiveBikeModels(): Collection
    {
        return BikeModel::query()->where('is_active', true)->orderBy('name')->get();
    }

    /**
     * Create a new spare part.
     *
     * @param  array{bike_model_id: int|string, name: string, part_number: string, category?: ?string, unit_price?: float|int|string, is_active?: bool}  $data
     */
    public function createSparePart(array $data): SparePart
    {
        return SparePart::create([
            'bike_model_id' => (int) $data['bike_model_id'],
            'name' => trim($data['name']),
            'part_number' => strtoupper(trim($data['part_number'])),
            'category' => $data['category'] ?? null,
            'unit_price' => $data['unit_price'] ?? 0,
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);
    }

    /**
     * Update an existing spare part.
     *
     * @param  array{bike_model_id: int|string, name: string, part_number: string, category?: ?string, unit_price?: float|int|string, is_active?: bool}  $data
     */
    public function updateSparePart(SparePart $sparePart, array $data): SparePart
    {
        $sparePart->update([
            'bike_model_id' => (int) $data['bike_model_id'],
            'name' => trim($data['name']),
            'part_number' => strtoupper(trim($data['part_number'])),
            'category' => $data['category'] ?? null,
            'unit_price' => $data['unit_price'] ?? 0,
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);

        return $sparePart;
    }

    /**
     * Soft delete a spare part.
     */
    public function deleteSparePart(SparePart $sparePart): void
    {
        $sparePart->delete();
    }
}
