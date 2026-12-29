<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PosSale extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'invoice_number',
        'fbr_invoice_no',
        'customer_type',
        'customer_id',
        'customer_name',
        'mechanic_id',
        'labor_fee',
        'subtotal',
        'tax_total',
        'fbr_pos_fee',
        'discount',
        'grand_total',
        'cash_received',
        'change_return',
        'sold_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'labor_fee' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'tax_total' => 'decimal:2',
            'fbr_pos_fee' => 'decimal:2',
            'discount' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'cash_received' => 'decimal:2',
            'change_return' => 'decimal:2',
            'sold_at' => 'datetime',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(PosSaleItem::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function mechanic(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mechanic_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Convert numeric grand total into Pakistani Rupees words for thermal receipt.
     */
    public function amountInWords(): string
    {
        $number = (int) round((float) $this->grand_total);
        if ($number <= 0) {
            return 'Rupees Zero Only';
        }

        return 'Rupees ' . self::convertNumberToWords($number) . ' Only';
    }

    private static function convertNumberToWords(int $number): string
    {
        $ones = [
            0 => '', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four',
            5 => 'Five', 6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
            10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen',
            14 => 'Fourteen', 15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen',
            18 => 'Eighteen', 19 => 'Nineteen',
        ];
        $tens = [
            2 => 'Twenty', 3 => 'Thirty', 4 => 'Forty', 5 => 'Fifty',
            6 => 'Sixty', 7 => 'Seventy', 8 => 'Eighty', 9 => 'Ninety',
        ];

        $parts = [];
        $crore = intdiv($number, 10000000);
        $number %= 10000000;
        $lakh = intdiv($number, 100000);
        $number %= 100000;
        $thousand = intdiv($number, 1000);
        $number %= 1000;
        $hundred = intdiv($number, 100);
        $remainder = $number % 100;

        $twoDigit = function (int $n) use ($ones, $tens): string {
            if ($n < 20) {
                return $ones[$n];
            }
            $t = $tens[intdiv($n, 10)];
            $o = $ones[$n % 10];
            return trim($t . ' ' . $o);
        };

        if ($crore > 0) {
            $parts[] = self::convertNumberToWords($crore) . ' Crore';
        }
        if ($lakh > 0) {
            $parts[] = self::convertNumberToWords($lakh) . ' Lakh';
        }
        if ($thousand > 0) {
            $parts[] = self::convertNumberToWords($thousand) . ' Thousand';
        }
        if ($hundred > 0) {
            $parts[] = $ones[$hundred] . ' Hundred';
        }
        if ($remainder > 0) {
            $parts[] = $twoDigit($remainder);
        }

        return implode(' ', $parts);
    }
}
