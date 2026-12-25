<?php

namespace App\Models;

use App\Services\InventoryService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ManufacturingBatch extends Model
{
    protected $fillable = [
        'code', 'product_id', 'quantity', 'unit', 'produced_at', 'expiry_date', 'notes', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:3',
            'produced_at' => 'datetime',
            'expiry_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        // Auto-calculate expiry from the product's shelf life when not supplied.
        static::saving(function (ManufacturingBatch $batch) {
            if (blank($batch->expiry_date)) {
                $shelfLife = (int) ($batch->product?->shelf_life_days ?? 0);

                if ($shelfLife > 0) {
                    $base = $batch->produced_at ? Carbon::parse($batch->produced_at) : now();
                    $batch->expiry_date = $base->copy()->addDays($shelfLife)->toDateString();
                }
            }
        });

        // Manufacturing output goes into plant / warehouse stock with its expiry.
        static::created(function (ManufacturingBatch $batch) {
            if ((float) $batch->quantity <= 0) {
                return;
            }

            InventoryService::recordIn(
                null,
                $batch->product_id,
                (float) $batch->quantity,
                $batch->unit ?? 'kg',
                $batch,
                null,
                null,
                $batch->id,
                $batch->expiry_date?->toDateString(),
            );
        });

        // Keep the plant stock movement in sync with edits.
        static::updated(function (ManufacturingBatch $batch) {
            $movement = StockMovement::query()
                ->where('reference_type', self::class)
                ->where('reference_id', $batch->id)
                ->where('type', 'in')
                ->first();

            if ($movement) {
                $movement->update([
                    'product_id' => $batch->product_id,
                    'quantity' => $batch->quantity,
                    'unit' => $batch->unit ?? 'kg',
                    'expiry_date' => $batch->expiry_date?->toDateString(),
                ]);
            }
        });

        static::deleted(function (ManufacturingBatch $batch) {
            StockMovement::query()
                ->where('reference_type', self::class)
                ->where('reference_id', $batch->id)
                ->delete();
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function cutBatches(): BelongsToMany
    {
        return $this->belongsToMany(CutBatch::class, 'manufacturing_batch_cut_batch')
            ->withPivot('quantity_kg')
            ->withTimestamps();
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function distributionItems(): HasMany
    {
        return $this->hasMany(DistributionItem::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
