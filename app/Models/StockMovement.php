<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    protected $fillable = [
        'store_id', 'product_id', 'lot_id', 'cut_batch_id', 'manufacturing_batch_id',
        'type', 'quantity', 'unit', 'reference_type', 'reference_id', 'occurred_at',
        'expiry_date', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:3',
            'occurred_at' => 'datetime',
            'expiry_date' => 'date',
        ];
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function lot(): BelongsTo
    {
        return $this->belongsTo(Lot::class);
    }

    public function cutBatch(): BelongsTo
    {
        return $this->belongsTo(CutBatch::class);
    }

    public function manufacturingBatch(): BelongsTo
    {
        return $this->belongsTo(ManufacturingBatch::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
