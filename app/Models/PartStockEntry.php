<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PartStockEntry extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'spare_part_id',
        'allocation_date',
        'quantity',
        'purchase_price',
        'sale_price',
        'gst_percentage',
        'gst_amount',
        'remarks',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'allocation_date' => 'date',
            'quantity' => 'integer',
            'purchase_price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'gst_percentage' => 'decimal:2',
            'gst_amount' => 'decimal:2',
        ];
    }

    public function sparePart(): BelongsTo
    {
        return $this->belongsTo(SparePart::class);
    }
}
