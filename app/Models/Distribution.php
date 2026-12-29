<?php

namespace App\Models;

use App\Services\InventoryService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\DB;

class Distribution extends Model
{
    public const STATUSES = [
        'drafted' => 'Drafted',
        'dispatched' => 'Dispatched',
        'in_transit' => 'In Transit',
        'delivered' => 'Delivered',
        'cancelled' => 'Cancelled',
    ];

    protected $fillable = [
        'code', 'from_store_id', 'to_store_id', 'vehicle_number', 'driver_name',
        'temperature_c', 'dispatched_at', 'received_at', 'status', 'notes', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'temperature_c' => 'decimal:2',
            'dispatched_at' => 'datetime',
            'received_at' => 'datetime',
        ];
    }

    /**
     * Filament colour token for the lifecycle status badge.
     */
    public function statusColor(): string
    {
        return match ($this->status) {
            'drafted' => 'gray',
            'dispatched' => 'info',
            'in_transit' => 'warning',
            'delivered' => 'success',
            'cancelled' => 'danger',
            default => 'gray',
        };
    }

    protected static function booted(): void
    {
        // Distributions always ship from the company's own plant / warehouse.
        // The plant is represented by a null from_store_id in the stock ledger.
        static::saving(function (Distribution $distribution) {
            $distribution->from_store_id = null;
        });
    }

    public function fromCompanyName(): string
    {
        return Store::plantName();
    }

    public function fromStore(): BelongsTo
    {
        return $this->belongsTo(Store::class, 'from_store_id');
    }

    public function toStore(): BelongsTo
    {
        return $this->belongsTo(Store::class, 'to_store_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(DistributionItem::class);
    }

    public function temperatureLogs(): MorphMany
    {
        return $this->morphMany(TemperatureLog::class, 'loggable');
    }

    /**
     * Record the shipment as delivered and move stock out of the source
     * (plant or store) and into the destination store.
     */
    public function deliver(): void
    {
        if ($this->status === 'delivered') {
            return;
        }

        DB::transaction(function () {
            foreach ($this->items()->get() as $item) {
                $expiry = $item->manufacturingBatch?->expiry_date?->toDateString()
                    ?? $item->cutBatch?->expiry_date?->toDateString()
                    ?? $item->lot?->expiry_date?->toDateString();

                InventoryService::recordOut(
                    $this->from_store_id,
                    $item->product_id,
                    (float) $item->quantity,
                    $item->unit,
                    $this,
                    $item->lot_id,
                    $item->cut_batch_id,
                    $item->manufacturing_batch_id,
                    $expiry,
                );

                InventoryService::recordIn(
                    $this->to_store_id,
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

            $this->update(['status' => 'delivered', 'received_at' => now()]);

            // If this delivery was created from a restock request, mark it received
            // and notify the shop manager who asked for it.
            $restockRequests = RestockRequest::query()
                ->where('distribution_id', $this->id)
                ->where('status', 'in_progress')
                ->with(['product', 'store', 'requester'])
                ->get();

            foreach ($restockRequests as $restockRequest) {
                $restockRequest->update([
                    'status' => 'received',
                    'handled_by' => auth()->id(),
                    'handled_at' => now(),
                ]);

                if ($restockRequest->requester) {
                    \Filament\Notifications\Notification::make()
                        ->title('Restock received')
                        ->body($restockRequest->quantity_kg.' kg '.($restockRequest->product?->name ?? 'product').' delivered to '.($restockRequest->store?->name ?? 'shop'))
                        ->icon('heroicon-o-check-circle')
                        ->success()
                        ->sendToDatabase($restockRequest->requester);
                }
            }
        });
    }
}
