<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CutBatch extends Model
{
    protected $fillable = [
        'code', 'lot_id', 'cut_type', 'quantity_kg', 'cut_at', 'expiry_date', 'notes', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'quantity_kg' => 'decimal:3',
            'cut_at' => 'datetime',
            'expiry_date' => 'date',
        ];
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
}
