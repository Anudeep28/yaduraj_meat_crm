<?php

namespace App\Models;

use App\Services\InventoryService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    public const STATUSES = [
        'draft' => 'Draft',
        'confirmed' => 'Confirmed',
        'invoiced' => 'Invoiced',
        'paid' => 'Paid',
        'delivered' => 'Delivered',
        'cancelled' => 'Cancelled',
    ];

    protected $fillable = [
        'order_number', 'store_id', 'customer_id', 'type', 'status',
        'subtotal', 'total', 'invoice_number', 'ordered_at', 'invoiced_at',
        'paid_at', 'notes', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'total' => 'decimal:2',
            'ordered_at' => 'datetime',
            'invoiced_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    /**
     * Filament colour token for the lifecycle status badge.
     */
    public function statusColor(): string
    {
        return match ($this->status) {
            'draft' => 'gray',
            'confirmed' => 'info',
            'invoiced' => 'warning',
            'paid', 'delivered' => 'success',
            'cancelled' => 'danger',
            default => 'gray',
        };
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Recompute each line total and the order totals from item quantity
     * and price (falling back to the product default price).
     */
    public function recalculateTotals(): void
    {
        $subtotal = 0.0;

        foreach ($this->items()->get() as $item) {
            $price = (float) ($item->unit_price ?: $item->product?->default_price ?: 0);
            $item->line_total = round((float) $item->quantity * $price, 2);
            $item->save();
            $subtotal += $item->line_total;
        }

        $this->update(['subtotal' => round($subtotal, 2), 'total' => round($subtotal, 2)]);
    }

    /**
     * Confirm the order and deduct stock from the selling store.
     */
    public function confirm(): void
    {
        if ($this->status !== 'draft') {
            return;
        }

        DB::transaction(function () {
            foreach ($this->items()->get() as $item) {
                $expiry = $item->manufacturingBatch?->expiry_date?->toDateString()
                    ?? $item->cutBatch?->expiry_date?->toDateString()
                    ?? $item->lot?->expiry_date?->toDateString();

                InventoryService::recordOut(
                    $this->store_id,
                    $item->product_id,
                    (float) $item->quantity,
                    $item->unit,
                    $this,
                    $item->lot_id,
                    $item->cut_batch_id,
                    $item->manufacturing_batch_id,
                    $expiry,
                );
            }

            $this->update(['status' => 'confirmed', 'ordered_at' => $this->ordered_at ?? now()]);
        });
    }
}
