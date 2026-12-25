<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'name', 'sku', 'category', 'unit', 'default_price', 'reorder_level', 'shelf_life_days', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'default_price' => 'decimal:2',
            'reorder_level' => 'decimal:3',
            'shelf_life_days' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function manufacturingBatches(): HasMany
    {
        return $this->hasMany(ManufacturingBatch::class);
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

    public function dailySales(): HasMany
    {
        return $this->hasMany(DailySale::class);
    }
}
