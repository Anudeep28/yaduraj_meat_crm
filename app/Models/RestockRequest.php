<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RestockRequest extends Model
{
    public const STATUSES = [
        'requested' => 'Requested',
        'in_progress' => 'Distribution created',
        'received' => 'Received',
        'cancelled' => 'Cancelled',
    ];

    protected $fillable = [
        'store_id', 'product_id', 'quantity_kg', 'status', 'notes',
        'requested_by', 'requested_at', 'handled_by', 'handled_at', 'distribution_id',
    ];

    protected function casts(): array
    {
        return [
            'quantity_kg' => 'decimal:3',
            'requested_at' => 'datetime',
            'handled_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // Notify admin / plant managers whenever a shop requests a restock.
        static::created(function (RestockRequest $request) {
            $recipients = User::role(['admin', 'plant-manager'])->get();

            if ($recipients->isEmpty()) {
                return;
            }

            \Filament\Notifications\Notification::make()
                ->title('New restock request')
                ->body($request->quantity_kg.' kg '.($request->product?->name ?? 'product').' for '.($request->store?->name ?? 'shop'))
                ->icon('heroicon-o-arrow-path-rounded-square')
                ->warning()
                ->sendToDatabase($recipients);

            // Best-effort email alert; never block the request if mail is misconfigured.
            try {
                $emails = $recipients->pluck('email')->filter()->unique()->values()->all();

                if ($emails !== []) {
                    \Illuminate\Support\Facades\Mail::to($emails)->send(new \App\Mail\RestockRequestAlert($request));
                }
            } catch (\Throwable $e) {
                logger()->warning('Restock email alert failed: '.$e->getMessage());
            }
        });
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function distribution(): BelongsTo
    {
        return $this->belongsTo(Distribution::class);
    }
}
