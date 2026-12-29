<?php

namespace App\Http\Controllers;

use App\Models\SparePart;
use App\Services\SparePartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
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

    /**
     * Export the entire spare_parts table data as an importable .sql file (Super Admin only).
     */
    public function exportSql(): Response
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403);

        $rows = DB::table('spare_parts')->orderBy('id')->get();
        $pdo = DB::connection()->getPdo();

        $lines = [
            '-- Fateh Jang Honda - spare_parts SQL Export',
            '-- Generated at: '.now()->format('Y-m-d H:i:s'),
            'SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";',
            'SET FOREIGN_KEY_CHECKS = 0;',
            '',
        ];

        if ($rows->isNotEmpty()) {
            $columns = array_keys((array) $rows->first());
            $colList = implode(', ', array_map(fn (string $c) => "`{$c}`", $columns));
            $updateList = implode(', ', array_map(
                fn (string $c) => "`{$c}` = VALUES(`{$c}`)",
                array_filter($columns, fn (string $c) => $c !== 'id')
            ));

            foreach ($rows as $row) {
                $rowArr = (array) $row;
                $vals = array_map(function ($val) use ($pdo) {
                    if ($val === null) {
                        return 'NULL';
                    }
                    if (is_bool($val)) {
                        return $val ? '1' : '0';
                    }
                    if (is_int($val) || is_float($val)) {
                        return (string) $val;
                    }

                    return $pdo->quote((string) $val);
                }, array_values($rowArr));

                $lines[] = "INSERT INTO `spare_parts` ({$colList}) VALUES (".implode(', ', $vals).") ON DUPLICATE KEY UPDATE {$updateList};";
            }
        } else {
            $lines[] = '-- No rows found in spare_parts table.';
        }

        $lines[] = '';
        $lines[] = 'SET FOREIGN_KEY_CHECKS = 1;';

        $filename = 'spare_parts_'.now()->format('Y-m-d_His').'.sql';

        return response(implode("\n", $lines)."\n", 200, [
            'Content-Type' => 'application/sql; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
