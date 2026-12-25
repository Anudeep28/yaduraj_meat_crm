<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DistributionItem extends Model
{
    protected $fillable = [
        'distribution_id', 'product_id', 'lot_id', 'cut_batch_id', 'manufacturing_batch_id',
        'quantity', 'unit',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:3',
        ];
    }

    public function distribution(): BelongsTo
    {
        return $this->belongsTo(Distribution::class);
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
