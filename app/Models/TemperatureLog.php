<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class TemperatureLog extends Model
{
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
}
