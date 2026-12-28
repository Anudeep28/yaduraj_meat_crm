<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Deadstock = animals that died at the plant before cutting.
 * Recording deadstock reduces the live animal count of the animal lot.
 */
class Deadstock extends Model
{
    public const REASONS = [
        'illness' => 'Illness / disease',
        'accident' => 'Accident / injury',
        'natural' => 'Natural death',
        'heat' => 'Heat stress',
        'other' => 'Other',
    ];

    protected $fillable = [
        'code', 'lot_id', 'animal_count', 'weight_kg', 'reason', 'recorded_at', 'notes', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'animal_count' => 'integer',
            'weight_kg' => 'decimal:3',
            'recorded_at' => 'datetime',
        ];
    }

    public function lot(): BelongsTo
    {
        return $this->belongsTo(Lot::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reasonLabel(): string
    {
        return self::REASONS[$this->reason] ?? ($this->reason ? ucfirst($this->reason) : '—');
    }
}
