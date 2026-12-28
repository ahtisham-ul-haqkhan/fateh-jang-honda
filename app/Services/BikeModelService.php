<?php

namespace App\Services;

use App\Models\BikeModel;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class BikeModelService
{
    /**
     * List non-trashed bike models, optionally filtered by active status.
     *
     * @return Collection<int, BikeModel>
     */
    public function listBikeModels(?string $status = 'all'): Collection
    {
        $query = BikeModel::query()->latest();

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        return $query->get();
    }

    /**
     * Create a new bike model with auto-generated slug and optional image upload.
     *
     * @param  array{name: string, engine_cc?: ?string, price: float|int|string, colors?: ?string, is_active?: bool}  $data
     */
    public function createBikeModel(array $data, ?UploadedFile $image = null): BikeModel
    {
        $slug = $this->generateUniqueSlug($data['name']);
        $imagePath = $image ? $this->storeImage($image, $slug) : null;

        return BikeModel::create([
            'name' => $data['name'],
            'slug' => $slug,
            'engine_cc' => $data['engine_cc'] ?? null,
            'price' => $data['price'],
            'colors' => $data['colors'] ?? null,
            'image' => $imagePath,
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);
    }

    /**
     * Update an existing bike model and optionally replace its image.
     *
     * @param  array{name: string, engine_cc?: ?string, price: float|int|string, colors?: ?string, is_active?: bool}  $data
     */
    public function updateBikeModel(BikeModel $bikeModel, array $data, ?UploadedFile $image = null): BikeModel
    {
        $slug = $this->generateUniqueSlug($data['name'], $bikeModel->id);
        $imagePath = $bikeModel->image;

        if ($image) {
            $this->deleteLocalImage($bikeModel->image);
            $imagePath = $this->storeImage($image, $slug);
        }

        $bikeModel->update([
            'name' => $data['name'],
            'slug' => $slug,
            'engine_cc' => $data['engine_cc'] ?? null,
            'price' => $data['price'],
            'colors' => $data['colors'] ?? null,
            'image' => $imagePath,
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);

        return $bikeModel;
    }

    /**
     * Soft delete a bike model.
     */
    public function deleteBikeModel(BikeModel $bikeModel): void
    {
        $bikeModel->delete();
    }

    /**
     * Store uploaded bike image in public/images/bikes.
     */
    protected function storeImage(UploadedFile $image, string $slug): string
    {
        $directory = public_path('images/bikes');
        if (! File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $extension = $image->getClientOriginalExtension() ?: 'webp';
        $filename = $slug.'-'.time().'.'.$extension;
        $image->move($directory, $filename);

        return 'images/bikes/'.$filename;
    }

    /**
     * Delete old local image file if it exists in public/images/bikes.
     */
    protected function deleteLocalImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'images/bikes/')) {
            $fullPath = public_path($path);
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }
    }

    /**
     * Generate a unique slug from the bike model name.
     */
    protected function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (
            BikeModel::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
