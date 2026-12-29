<?php

namespace App\Services;

use App\Models\PartStockEntry;
use App\Models\SparePart;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    /**
     * List all non-trashed stock allocation entries.
     *
     * @return Collection<int, PartStockEntry>
     */
    public function listStockEntries(): Collection
    {
        return PartStockEntry::query()
            ->with(['sparePart.bikeModel'])
            ->latest('allocation_date')
            ->latest('id')
            ->get();
    }

    /**
     * Get active spare parts with bike model for selection.
     *
     * @return Collection<int, SparePart>
     */
    public function getActiveParts(): Collection
    {
        return SparePart::query()
            ->with('bikeModel')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    /**
     * Add stock for a spare part, calculate GST, and update POS sale price + stock_qty.
     *
     * @param  array<string, mixed>  $data
     */
    public function addStock(array $data, ?int $userId = null): PartStockEntry
    {
        return DB::transaction(function () use ($data, $userId) {
            $part = SparePart::lockForUpdate()->findOrFail((int) $data['spare_part_id']);

            $qty = (int) $data['quantity'];
            $purchasePrice = (float) $data['purchase_price'];
            $salePrice = (float) $data['sale_price'];
            $gstPercent = (float) ($data['gst_percentage'] ?? 18);
            $gstAmount = round(($purchasePrice * $gstPercent) / 100, 2);

            $entry = PartStockEntry::create([
                'spare_part_id' => $part->id,
                'allocation_date' => $data['allocation_date'],
                'quantity' => $qty,
                'purchase_price' => $purchasePrice,
                'sale_price' => $salePrice,
                'gst_percentage' => $gstPercent,
                'gst_amount' => $gstAmount,
                'remarks' => filled($data['remarks'] ?? null) ? trim((string) $data['remarks']) : null,
                'created_by' => $userId,
            ]);

            $part->update([
                'stock_qty' => $part->stock_qty + $qty,
                'purchase_price' => $purchasePrice,
                'gst_percentage' => $gstPercent,
                'unit_price' => $salePrice, // POS uses spare_parts.unit_price
            ]);

            return $entry;
        });
    }

    /**
     * Update an existing stock entry, adjust spare part stock_qty by delta, and update POS rate.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateStockEntry(PartStockEntry $entry, array $data): PartStockEntry
    {
        return DB::transaction(function () use ($entry, $data) {
            $oldQty = $entry->quantity;
            $newQty = (int) $data['quantity'];
            $qtyDiff = $newQty - $oldQty;

            $purchasePrice = (float) $data['purchase_price'];
            $salePrice = (float) $data['sale_price'];
            $gstPercent = (float) ($data['gst_percentage'] ?? 18);
            $gstAmount = round(($purchasePrice * $gstPercent) / 100, 2);

            $entry->update([
                'allocation_date' => $data['allocation_date'],
                'quantity' => $newQty,
                'purchase_price' => $purchasePrice,
                'sale_price' => $salePrice,
                'gst_percentage' => $gstPercent,
                'gst_amount' => $gstAmount,
                'remarks' => filled($data['remarks'] ?? null) ? trim((string) $data['remarks']) : null,
            ]);

            if ($part = $entry->sparePart) {
                $part->update([
                    'stock_qty' => max(0, $part->stock_qty + $qtyDiff),
                    'purchase_price' => $purchasePrice,
                    'gst_percentage' => $gstPercent,
                    'unit_price' => $salePrice,
                ]);
            }

            return $entry;
        });
    }

    /**
     * Soft delete a stock entry and revert the added stock quantity.
     */
    public function deleteStockEntry(PartStockEntry $entry): void
    {
        DB::transaction(function () use ($entry) {
            $part = $entry->sparePart;
            if ($part) {
                $part->update([
                    'stock_qty' => max(0, $part->stock_qty - $entry->quantity),
                ]);
            }
            $entry->delete();
        });
    }
}
