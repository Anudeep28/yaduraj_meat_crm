<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CutBatch extends Model
{
    /**
     * Butchering cuts / parts that can be produced from an animal lot.
     */
    public const CUT_TYPES = [
        'whole' => 'Whole animal / carcass',
        'leg_piece' => 'Leg piece',
        'shoulder' => 'Shoulder',
        'loin' => 'Loin / rack',
        'belly_ribs' => 'Belly / ribs',
        'head' => 'Head',
        'neck' => 'Neck',
        'trotters' => 'Trotters',
        'offal' => 'Offal / organs',
        'mince_trim' => 'Mince / trim',
        'mixed' => 'Mixed cuts',
        'other' => 'Other',
    ];

    protected $fillable = [
        'code', 'lot_id', 'animals_cut', 'cut_type', 'quantity_kg', 'cut_at', 'expiry_date', 'notes', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'animals_cut' => 'integer',
            'quantity_kg' => 'decimal:3',
            'cut_at' => 'datetime',
            'expiry_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        // A recorded cutting moves an "In Cutting" lot to "Cut".
        static::saved(function (CutBatch $batch) {
            $lot = $batch->lot;

            if ($lot && $lot->status === 'in_cutting' && $lot->cutBatches()->exists()) {
                $lot->update(['status' => 'cut']);
            }
        });
    }

    public function lot(): BelongsTo
    {
        return $this->belongsTo(Lot::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function manufacturingBatches(): BelongsToMany
    {
        return $this->belongsToMany(ManufacturingBatch::class, 'manufacturing_batch_cut_batch')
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

    public function cutTypeLabel(): string
    {
        return self::CUT_TYPES[$this->cut_type] ?? ($this->cut_type ? ucfirst(str_replace('_', ' ', $this->cut_type)) : '—');
    }
}
