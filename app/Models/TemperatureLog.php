<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class TemperatureLog extends Model
{
    public const LOCATIONS = [
        'cold_room' => 'Cold Room',
        'plant_chiller' => 'Plant Chiller',
        'vehicle' => 'Vehicle / Transport',
        'store_chiller' => 'Store Chiller',
        'other' => 'Other',
    ];

    public const SAFE_MIN_C = -1.0;

    public const SAFE_MAX_C = 7.0;

    protected $fillable = [
        'loggable_type', 'loggable_id', 'location', 'temperature_c', 'logged_at', 'recorded_by', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'temperature_c' => 'decimal:2',
            'logged_at' => 'datetime',
        ];
    }

    public function loggable(): MorphTo
    {
        return $this->morphTo();
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function isExcursion(): bool
    {
        $temperature = (float) $this->temperature_c;

        return $temperature < self::SAFE_MIN_C || $temperature > self::SAFE_MAX_C;
    }

    public static function locationLabelFor(?string $location): string
    {
        if (! $location) {
            return 'Other';
        }

        return self::LOCATIONS[$location] ?? ucfirst(str_replace('_', ' ', $location));
    }

    public function locationLabel(): string
    {
        return self::locationLabelFor($this->location);
    }
}
