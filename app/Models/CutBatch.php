<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CutBatch extends Model
{
    /**
     * Butchering cuts / parts that can be produced from an animal lot.
     */
    public const CUT_TYPES = [
        'whole' => 'Whole animal / carcass',
        'leg_piece' => 'Leg piece',
        'shoulder' => 'Shoulder',
        'loin' => 'Loin / rack',
        'belly_ribs' => 'Belly / ribs',
        'head' => 'Head',
        'neck' => 'Neck',
        'trotters' => 'Trotters',
        'offal' => 'Offal / organs',
        'mince_trim' => 'Mince / trim',
        'mixed' => 'Mixed cuts',
        'other' => 'Other',
    ];

    protected $fillable = [
        'code', 'lot_id', 'animals_cut', 'cut_type', 'cut_rows', 'quantity_kg',
        'cut_at', 'expiry_date', 'notes', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'animals_cut' => 'integer',
            'cut_rows' => 'array',
            'quantity_kg' => 'decimal:3',
            'cut_at' => 'datetime',
            'expiry_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        // Derive the total kg produced and cut type from the butchering rows.
        static::saving(function (CutBatch $batch) {
            $batch->normalizeCutRows();
        });

        // A recorded cutting moves a "Live at Plant" lot to "Cut".
        static::saved(function (CutBatch $batch) {
            $lot = $batch->lot;

            if ($lot && $lot->status === 'live' && $lot->cutBatches()->exists()) {
                $lot->update(['status' => 'cut']);
            }
        });
    }

    /**
     * Normalise cut_rows and derive cut_type + quantity_kg from them.
     * Each row: butchering part, pieces (optional), weight_kg (required).
     */
    public function normalizeCutRows(): void
    {
        $rows = [];

        foreach (($this->cut_rows ?? []) as $row) {
            if (! is_array($row) || empty($row['part'])) {
                continue;
            }

            $rows[] = [
                'part' => (string) $row['part'],
                'pieces' => isset($row['pieces']) && $row['pieces'] !== '' && $row['pieces'] !== null ? max(0, (int) $row['pieces']) : null,
                'weight_kg' => isset($row['weight_kg']) && $row['weight_kg'] !== '' && $row['weight_kg'] !== null ? round((float) $row['weight_kg'], 3) : 0.0,
            ];
        }

        // Backward compatibility: a single legacy cut_type + quantity_kg with no rows.
        if ($rows === [] && (float) $this->quantity_kg > 0) {
            $rows[] = [
                'part' => $this->cut_type ?: 'other',
                'pieces' => null,
                'weight_kg' => round((float) $this->quantity_kg, 3),
            ];
        }

        $this->cut_rows = $rows !== [] ? $rows : null;

        if ($rows !== []) {
            $this->quantity_kg = round((float) array_sum(array_column($rows, 'weight_kg')), 3);
            $parts = array_values(array_unique(array_column($rows, 'part')));
            $this->cut_type = count($parts) === 1 ? $parts[0] : 'mixed';
        }
    }

    /**
     * Normalised butchering rows.
     *
     * @return array<int, array<string, mixed>>
     */
    public function cutRows(): array
    {
        $rows = [];

        foreach (($this->cut_rows ?? []) as $row) {
            if (! is_array($row) || empty($row['part'])) {
                continue;
            }

            $rows[] = [
                'part' => (string) $row['part'],
                'label' => self::CUT_TYPES[$row['part']] ?? ucfirst(str_replace('_', ' ', (string) $row['part'])),
                'pieces' => isset($row['pieces']) && $row['pieces'] !== null ? (int) $row['pieces'] : null,
                'weight_kg' => isset($row['weight_kg']) && $row['weight_kg'] !== null ? (float) $row['weight_kg'] : 0.0,
            ];
        }

        return $rows;
    }

    /**
     * Compact butchering summary, e.g. "Leg piece ×4 pcs · 12 kg; Head ×2 pcs · 3 kg".
     */
    public function cutSummary(bool $withWeights = true): string
    {
        $rows = $this->cutRows();

        if ($rows === []) {
            return $this->cut_type ? (self::CUT_TYPES[$this->cut_type] ?? ucfirst((string) $this->cut_type)) : '—';
        }

        return implode('; ', array_map(function (array $row) use ($withWeights): string {
            $text = $row['label'];

            if ($row['pieces'] !== null) {
                $text .= ' ×'.number_format($row['pieces']).' pcs';
            }

            if ($withWeights) {
                $text .= ' · '.number_format($row['weight_kg'], 3).' kg';
            }

            return $text;
        }, $rows));
    }

    public function lot(): BelongsTo
    {
        return $this->belongsTo(Lot::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function manufacturingBatches(): BelongsToMany
    {
        return $this->belongsToMany(ManufacturingBatch::class, 'manufacturing_batch_cut_batch')
            ->withPivot('quantity_kg')
            ->withTimestamps();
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

    public function cutTypeLabel(): string
    {
        return self::CUT_TYPES[$this->cut_type] ?? ($this->cut_type ? ucfirst(str_replace('_', ' ', $this->cut_type)) : '—');
    }
}
