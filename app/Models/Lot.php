<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lot extends Model
{
    public const STATUSES = [
        'received' => 'Received',
        'in_cutting' => 'In Cutting',
        'cut' => 'Cut',
        'in_manufacturing' => 'In Manufacturing',
        'completed' => 'Completed',
        'recalled' => 'Recalled',
    ];

    protected $fillable = [
        'code', 'supplier_id', 'species', 'quantity_kg', 'received_at',
        'slaughter_date', 'expiry_date', 'status', 'notes', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'quantity_kg' => 'decimal:3',
            'received_at' => 'datetime',
            'slaughter_date' => 'date',
            'expiry_date' => 'date',
        ];
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function cutBatches(): HasMany
    {
        return $this->hasMany(CutBatch::class);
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

    public function recalls(): HasMany
    {
        return $this->hasMany(Recall::class);
    }
}
