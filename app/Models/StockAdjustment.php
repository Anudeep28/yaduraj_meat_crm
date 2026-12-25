<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockAdjustment extends Model
{
    public const TYPES = [
        'wastage' => 'Wastage',
        'spoilage' => 'Spoilage',
        'damage' => 'Damage',
        'count_increase' => 'Stock count (increase)',
        'count_decrease' => 'Stock count (decrease)',
        'return' => 'Return to stock',
    ];

    protected $fillable = [
        'store_id', 'product_id', 'type', 'quantity_kg', 'notes', 'adjusted_at', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'quantity_kg' => 'decimal:3',
            'adjusted_at' => 'datetime',
        ];
    }

    public static function isIncrease(string $type): bool
    {
        return in_array($type, ['count_increase', 'return'], true);
    }

    public function signedQuantity(): float
    {
        $qty = (float) $this->quantity_kg;

        return self::isIncrease($this->type) ? $qty : -$qty;
    }

    protected static function booted(): void
    {
        // Keep the stock ledger in sync: an adjustment is a signed "adjust" movement.
        static::saved(function (StockAdjustment $adjustment) {
            StockMovement::updateOrCreate(
                [
                    'reference_type' => StockAdjustment::class,
                    'reference_id' => $adjustment->id,
                    'type' => 'adjust',
                ],
                [
                    'store_id' => $adjustment->store_id,
                    'product_id' => $adjustment->product_id,
                    'quantity' => $adjustment->signedQuantity(),
                    'unit' => 'kg',
                    'occurred_at' => $adjustment->adjusted_at ?? now(),
                    'created_by' => $adjustment->created_by,
                ]
            );
        });

        static::deleted(function (StockAdjustment $adjustment) {
            StockMovement::where('reference_type', StockAdjustment::class)
                ->where('reference_id', $adjustment->id)
                ->delete();
        });
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
