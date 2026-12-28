<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lot extends Model
{
    public const STATUSES = [
        'live' => 'Live at Plant',
        'cut' => 'Cut',
        'in_manufacturing' => 'In Manufacturing',
        'completed' => 'Completed',
        'recalled' => 'Recalled',
    ];

    /**
     * Why the animals are being added to the plant.
     */
    public const PURPOSES = [
        'cutting' => 'For cutting (meat)',
        'breeding' => 'For breeding',
        'rearing' => 'For rearing / fattening',
        'other' => 'Other',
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
        'code', 'species', 'purpose', 'animal_count', 'animals_to_cut', 'cut_plan', 'live_weight_kg',
        'slaughter_date', 'expiry_date', 'status', 'notes', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'animal_count' => 'integer',
            'animals_to_cut' => 'integer',
            'cut_plan' => 'array',
            'live_weight_kg' => 'decimal:3',
            'slaughter_date' => 'date',
            'expiry_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        // Keep the cutting plan and the auto-calculated "animals to be cut" in sync.
        static::saving(function (Lot $lot) {
            $lot->normalizeCutPlan();
        });
    }

    /**
     * Normalise cut_plan rows and derive animals_to_cut from the plan
     * (the highest "animals" value across rows — the number of animals cut).
     */
    public function normalizeCutPlan(): void
    {
        if ($this->purpose !== null && $this->purpose !== 'cutting') {
            $this->cut_plan = null;
            $this->animals_to_cut = 0;

            return;
        }

        $plan = [];

        foreach (($this->cut_plan ?? []) as $row) {
            if (! is_array($row) || empty($row['part'])) {
                continue;
            }

            $plan[] = [
                'part' => (string) $row['part'],
                'animals' => max(0, (int) ($row['animals'] ?? 0)),
                'pieces' => isset($row['pieces']) && $row['pieces'] !== '' && $row['pieces'] !== null ? max(0, (int) $row['pieces']) : null,
                'weight_kg' => isset($row['weight_kg']) && $row['weight_kg'] !== '' && $row['weight_kg'] !== null ? round((float) $row['weight_kg'], 3) : null,
            ];
        }

        $this->cut_plan = $plan !== [] ? $plan : null;
        $maxAnimals = $plan !== [] ? max(array_column($plan, 'animals')) : 0;
        $this->animals_to_cut = min((int) $this->animal_count, $maxAnimals);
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
     * Normalised cutting-plan rows (part, animals used, pieces, weight kg).
     *
     * @return array<int, array<string, mixed>>
     */
    public function cutPlanRows(): array
    {
        $rows = [];

        foreach (($this->cut_plan ?? []) as $row) {
            if (! is_array($row) || empty($row['part'])) {
                continue;
            }

            $rows[] = [
                'part' => (string) $row['part'],
                'label' => CutBatch::CUT_TYPES[$row['part']] ?? ucfirst(str_replace('_', ' ', (string) $row['part'])),
                'animals' => (int) ($row['animals'] ?? 0),
                'pieces' => isset($row['pieces']) && $row['pieces'] !== null ? (int) $row['pieces'] : null,
                'weight_kg' => isset($row['weight_kg']) && $row['weight_kg'] !== null ? (float) $row['weight_kg'] : null,
            ];
        }

        return $rows;
    }

    /**
     * Planned meat (kg) from the cutting plan = sum of row weights.
     */
    public function plannedKg(): float
    {
        return round((float) array_sum(array_map(fn ($row) => (float) ($row['weight_kg'] ?? 0), $this->cutPlanRows())), 3);
    }

    /**
     * Compact cutting-plan text, e.g. "Leg piece ×4 pcs · 12 kg; Head ×2 pcs · 3 kg".
     */
    public function cutPlanSummary(bool $withWeights = true): string
    {
        $rows = $this->cutPlanRows();

        if ($rows === []) {
            return '—';
        }

        return implode('; ', array_map(function (array $row) use ($withWeights): string {
            $text = $row['label'];

            if ($row['pieces'] !== null) {
                $text .= ' ×'.number_format($row['pieces']).' pcs';
            }

            if ($withWeights && $row['weight_kg'] !== null) {
                $text .= ' · '.number_format($row['weight_kg'], 3).' kg';
            }

            return $text;
        }, $rows));
    }

    /**
     * Human labels for the cuts/parts: from the cutting plan, falling back to
     * the cut batches recorded against the lot.
     *
     * @return array<int, string>
     */
    public function cutPartLabels(): array
    {
        $labels = array_values(array_unique(array_column($this->cutPlanRows(), 'label')));

        if ($labels !== []) {
            return $labels;
        }

        return $this->cutBatches()
            ->pluck('cut_type')
            ->filter()
            ->map(fn ($type) => CutBatch::CUT_TYPES[$type] ?? ucfirst(str_replace('_', ' ', (string) $type)))
            ->unique()
            ->values()
            ->all();
    }

    public function speciesLabel(): string
    {
        return self::SPECIES[$this->species] ?? ($this->species ? ucfirst($this->species) : '—');
    }

    public function purposeLabel(): string
    {
        return self::PURPOSES[$this->purpose] ?? ucfirst((string) ($this->purpose ?: '—'));
    }

    /**
     * Dropdown label that makes the species and live count obvious:
     * "LOT-DEMO-01 · Pork (pig) · 4 live".
     */
    public function selectLabel(): string
    {
        return $this->code.' · '.$this->speciesLabel().' · '.$this->remainingAnimals().' live';
    }

    /**
     * Lot options for dropdowns that need a lot with live animals, with clear
     * species + live count labels. $includeLotId/$extraAnimals keep the current
     * record's lot selectable when editing a cut batch or deadstock record.
     *
     * @return array<int, string>
     */
    public static function selectionOptions(?int $includeLotId = null, int $extraAnimals = 0): array
    {
        return static::query()
            ->withAnimalStock()
            ->orderBy('code')
            ->get()
            ->filter(fn (self $lot): bool => ($lot->remainingAnimals() + ($includeLotId === $lot->id ? max(0, $extraAnimals) : 0)) > 0)
            ->mapWithKeys(fn (self $lot): array => [$lot->id => $lot->selectLabel()])
            ->all();
    }
}
