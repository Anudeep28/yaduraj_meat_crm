<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lot extends Model
{
    public const STATUSES = [
        'in_cutting' => 'In Cutting',
        'cut' => 'Cut',
        'in_manufacturing' => 'In Manufacturing',
        'completed' => 'Completed',
        'recalled' => 'Recalled',
    ];

    public const SPECIES = [
        'beef' => 'Beef (cattle)',
        'chicken' => 'Chicken',
        'lamb' => 'Lamb / sheep',
        'goat' => 'Goat',
        'pork' => 'Pork (pig)',
        'other' => 'Other',
    ];

    protected $fillable = [
        'code', 'species', 'animal_count', 'animals_to_cut', 'cut_parts', 'live_weight_kg',
        'slaughter_date', 'expiry_date', 'status', 'notes', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'animal_count' => 'integer',
            'animals_to_cut' => 'integer',
            'cut_parts' => 'array',
            'live_weight_kg' => 'decimal:3',
            'slaughter_date' => 'date',
            'expiry_date' => 'date',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function cutBatches(): HasMany
    {
        return $this->hasMany(CutBatch::class);
    }

    public function deadstocks(): HasMany
    {
        return $this->hasMany(Deadstock::class);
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

    /**
     * Eager-load the animal stock totals used by the accessors below.
     */
    public function scopeWithAnimalStock($query)
    {
        return $query
            ->withSum('cutBatches as animals_cut_sum', 'animals_cut')
            ->withSum('cutBatches as produced_kg_sum', 'quantity_kg')
            ->withSum('deadstocks as dead_animals_sum', 'animal_count');
    }

    /**
     * Number of animals from this lot that have been cut (sum of cut batches).
     */
    public function animalsCut(): int
    {
        return (int) ($this->attributes['animals_cut_sum'] ?? $this->cutBatches()->sum('animals_cut'));
    }

    /**
     * Number of animals from this lot recorded as deadstock before cutting.
     */
    public function deadAnimals(): int
    {
        return (int) ($this->attributes['dead_animals_sum'] ?? $this->deadstocks()->sum('animal_count'));
    }

    /**
     * Live animals still at the plant for this lot:
     * animals received - animals cut - deadstock.
     */
    public function remainingAnimals(): int
    {
        return max(0, (int) $this->animal_count - $this->animalsCut() - $this->deadAnimals());
    }

    /**
     * Meat produced (kg) from the animals in this lot = sum of cut batch quantities.
     */
    public function producedKg(): float
    {
        return round((float) ($this->attributes['produced_kg_sum'] ?? $this->cutBatches()->sum('quantity_kg')), 3);
    }

    /**
     * Dressing yield: meat produced kg / live weight kg, as a percentage.
     */
    public function yieldPercent(): ?float
    {
        $live = (float) $this->live_weight_kg;

        if ($live <= 0) {
            return null;
        }

        return round(($this->producedKg() / $live) * 100, 1);
    }

    /**
     * Human labels for the planned cuts/parts on this lot.
     *
     * @return array<int, string>
     */
    public function cutPartLabels(): array
    {
        return collect($this->cut_parts ?? [])
            ->map(fn ($part) => CutBatch::CUT_TYPES[$part] ?? ucfirst(str_replace('_', ' ', (string) $part)))
            ->values()
            ->all();
    }

    public function speciesLabel(): string
    {
        return self::SPECIES[$this->species] ?? ($this->species ? ucfirst($this->species) : '—');
    }
}
