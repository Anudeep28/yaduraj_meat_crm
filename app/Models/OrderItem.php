<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'product_id', 'lot_id', 'cut_batch_id', 'manufacturing_batch_id',
        'quantity', 'unit', 'unit_price', 'line_total',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:3',
            'unit_price' => 'decimal:2',
            'line_total' => 'decimal:2',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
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
}
