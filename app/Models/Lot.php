<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * An Animal Lot is a group of live animals added to the plant's livestock stock.
 * Cutting details (butchering rows, kg produced, expiry) live on Cut Batches.
 */
class Lot extends Model
{
    /**
     * Stored status is automatic only: live → cut (first Cut Batch), or recalled
     * (a Recall was raised for this lot). Users never pick a status.
     * The read-only "State" shown in the UI is derived by stateLabel().
     */
    public const STATUSES = [
        'live' => 'Live at Plant',
        'cut' => 'Cut',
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
        'code', 'species', 'purpose', 'animal_count', 'live_weight_kg',
        'status', 'notes', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'animal_count' => 'integer',
            'live_weight_kg' => 'decimal:3',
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
            ->with('cutBatches')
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
     * Animals still to be cut = live animals on lots whose purpose is "For cutting".
     * Breeding / rearing / other lots are not counted as to-cut.
     */
    public function toCut(): int
    {
        return $this->purpose === 'cutting' ? $this->remainingAnimals() : 0;
    }

    /**
     * Total animals still to cut across all "For cutting" lots. Uses summed
     * cut / deadstock columns so sidebar and dashboard counts stay live
     * without loading each lot's full history.
     */
    public static function stillToCutCount(): int
    {
        return (int) static::query()
            ->where('purpose', 'cutting')
            ->withSum('cutBatches as animals_cut_sum', 'animals_cut')
            ->withSum('deadstocks as dead_animals_sum', 'animal_count')
            ->get(['id', 'purpose', 'animal_count'])
            ->sum(fn (self $lot): int => $lot->toCut());
    }

    /**
     * Read-only display state derived from actual records:
     * recalled (a recall was raised), deadstock (no live animals, no cuts),
     * live (no cuts yet), partly_cut (some cut, some live), fully_cut (none live).
     */
    public function stateKey(): string
    {
        if ($this->status === 'recalled') {
            return 'recalled';
        }

        $cut = $this->animalsCut();
        $live = $this->remainingAnimals();

        if ($cut === 0) {
            return ($live === 0 && $this->deadAnimals() > 0) ? 'deadstock' : 'live';
        }

        return $live > 0 ? 'partly_cut' : 'fully_cut';
    }

    public function stateLabel(): string
    {
        return match ($this->stateKey()) {
            'recalled' => 'Recalled',
            'deadstock' => 'No live animals (deadstock)',
            'partly_cut' => 'Partly Cut',
            'fully_cut' => 'Fully Cut',
            default => 'Live at Plant',
        };
    }

    /**
     * Filament colour token for the derived state shown in badges.
     */
    public function stateColor(): string
    {
        return match ($this->stateKey()) {
            'live' => 'success',
            'partly_cut' => 'warning',
            'fully_cut' => 'primary',
            'deadstock', 'recalled' => 'danger',
            default => 'gray',
        };
    }

    /**
     * Meat produced (kg) from the animals in this lot = sum of cut batch quantities.
     */
    public function producedKg(): float
    {
        return round((float) ($this->attributes['produced_kg_sum'] ?? $this->cutBatches()->sum('quantity_kg')), 3);
    }

    /**
     * Dressing yield: meat produced kg / live weight of the animals actually cut.
     * The live weight is apportioned by animals cut (live weight × animals cut ÷ animals in lot).
     */
    public function yieldPercent(): ?float
    {
        $live = (float) $this->live_weight_kg;
        $count = (int) $this->animal_count;
        $cut = $this->animalsCut();

        if ($live <= 0 || $count <= 0 || $cut <= 0) {
            return null;
        }

        $liveUsed = $live * min(1, $cut / $count);

        if ($liveUsed <= 0) {
            return null;
        }

        return round(($this->producedKg() / $liveUsed) * 100, 1);
    }

    /**
     * Human labels for the cuts/parts produced from this lot (from cut batches).
     *
     * @return array<int, string>
     */
    public function cutPartLabels(): array
    {
        $batches = $this->relationLoaded('cutBatches') ? $this->cutBatches : $this->cutBatches()->get();
        $labels = [];

        foreach ($batches as $batch) {
            foreach ($batch->cutRows() as $row) {
                $labels[$row['part']] = $row['label'];
            }
        }

        return array_values($labels);
    }

    public function speciesLabel(): string
    {
        return self::SPECIES[$this->species] ?? ($this->species ? ucfirst($this->species) : '—');
    }

    public function purposeLabel(): string
    {
        return self::PURPOSES[$this->purpose] ?? ucfirst((string) ($this->purpose ?: '—'));
    }

    public function shortPurposeLabel(): string
    {
        return match ($this->purpose) {
            'cutting' => 'For cutting',
            'breeding' => 'For breeding',
            'rearing' => 'For rearing',
            default => 'Other',
        };
    }

    /**
     * Dropdown label that makes species, live count and purpose obvious:
     * "LOT-DEMO-01 · Pork (pig) · 4 live · For cutting".
     */
    public function selectLabel(): string
    {
        return $this->code.' · '.$this->speciesLabel().' · '.$this->remainingAnimals().' live · '.$this->shortPurposeLabel();
    }

    /**
     * Lot options for dropdowns that need a lot with live animals. $includeLotId /
     * $extraAnimals keep the current record's lot selectable when editing a cut
     * batch or deadstock record.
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
