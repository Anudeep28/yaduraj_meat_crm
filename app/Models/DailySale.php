<?php

namespace App\Models;

use App\Services\InventoryService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailySale extends Model
{
    protected $fillable = [
        'store_id', 'sale_date', 'product_id', 'quantity_kg',
        'rate_per_kg', 'amount', 'customer_name', 'payment_mode',
        'notes', 'created_by',
    ];

    public ?int $previousStoreId = null;

    public ?int $previousProductId = null;

    protected function casts(): array
    {
        return [
            'sale_date' => 'date',
            'quantity_kg' => 'decimal:3',
            'rate_per_kg' => 'decimal:2',
            'amount' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (DailySale $sale) {
            $sale->amount = round((float) $sale->quantity_kg * (float) $sale->rate_per_kg, 2);
        });

        static::updating(function (DailySale $sale) {
            $sale->previousStoreId = $sale->getOriginal('store_id');
            $sale->previousProductId = $sale->getOriginal('product_id');
        });

        // Keep the shop's stock ledger in sync: every daily sale line is split
        // across the oldest-expiry stock layers it consumed (per batch/lot).
        static::saved(function (DailySale $sale) {
            if ($sale->previousStoreId) {
                InventoryService::syncDailySaleMovements((int) $sale->previousStoreId, (int) $sale->previousProductId);
            }

            InventoryService::syncDailySaleMovements((int) $sale->store_id, (int) $sale->product_id);

            $sale->previousStoreId = null;
            $sale->previousProductId = null;
        });

        static::deleted(function (DailySale $sale) {
            InventoryService::syncDailySaleMovements((int) $sale->store_id, (int) $sale->product_id);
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
