<?php

namespace App\Filament\Pages;

use App\Models\Lot;
use Filament\Pages\Page;

/**
 * Plant live-animal stock: how many animals are on hand, how many are cut,
 * deadstock, kg produced and yield — derived live from Animal Lots, Cut
 * Batches and Deadstock, so it updates as soon as those records are saved.
 */
class AnimalStockPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-circle-stack';

    protected static ?string $navigationGroup = 'Livestock';

    protected static ?string $navigationLabel = 'Animal Stock';

    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.pages.animal-stock';

    public array $rows = [];

    public array $speciesRows = [];

    public array $totals = [
        'lots' => 0,
        'animals' => 0,
        'to_cut' => 0,
        'left_to_cut' => 0,
        'cut' => 0,
        'dead' => 0,
        'live' => 0,
        'produced' => 0.0,
        'live_weight' => 0.0,
        'yield_weight' => 0.0,
        'yield' => null,
    ];

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['admin', 'plant-manager']) ?? false;
    }

    public function getTitle(): string
    {
        return 'Animal Stock';
    }

    public function mount(): void
    {
        $lots = Lot::query()->withAnimalStock()->orderBy('code')->get();

        $rows = [];
        $species = [];
        $totals = $this->totals;

        foreach ($lots as $lot) {
            $cut = $lot->animalsCut();
            $dead = $lot->deadAnimals();
            $live = $lot->remainingAnimals();
            $produced = $lot->producedKg();
            $liveWeight = (float) $lot->live_weight_kg;
            $yield = $lot->yieldPercent();
            $speciesKey = $lot->species ?: 'other';
            $speciesLabel = $lot->speciesLabel();
            $leftToCut = max(0, min($live, (int) $lot->animals_to_cut - $cut));

            $rows[] = [
                'id' => $lot->id,
                'code' => $lot->code,
                'species' => $speciesLabel,
                'purpose' => $lot->purposeLabel(),
                'purpose_key' => $lot->purpose,
                'parts' => $lot->cutPlanSummary(false),
                'animals' => (int) $lot->animal_count,
                'to_cut' => (int) $lot->animals_to_cut,
                'left_to_cut' => $leftToCut,
                'cut' => $cut,
                'dead' => $dead,
                'live' => $live,
                'planned' => $lot->plannedKg(),
                'produced' => $produced,
                'yield' => $yield,
                'status' => Lot::STATUSES[$lot->status] ?? ucfirst((string) $lot->status),
                'status_key' => $lot->status,
                'expiry' => $lot->expiry_date?->toDateString(),
            ];

            $species[$speciesKey] ??= [
                'species' => $speciesLabel,
                'lots' => 0,
                'animals' => 0,
                'to_cut' => 0,
                'left_to_cut' => 0,
                'cut' => 0,
                'dead' => 0,
                'live' => 0,
                'produced' => 0.0,
                'live_weight' => 0.0,
                'yield_weight' => 0.0,
            ];

            $species[$speciesKey]['lots']++;
            $species[$speciesKey]['animals'] += (int) $lot->animal_count;
            $species[$speciesKey]['to_cut'] += (int) $lot->animals_to_cut;
            $species[$speciesKey]['left_to_cut'] += $leftToCut;
            $species[$speciesKey]['cut'] += $cut;
            $species[$speciesKey]['dead'] += $dead;
            $species[$speciesKey]['live'] += $live;
            $species[$speciesKey]['produced'] += $produced;
            $species[$speciesKey]['live_weight'] += $liveWeight;

            $totals['lots']++;
            $totals['animals'] += (int) $lot->animal_count;
            $totals['to_cut'] += (int) $lot->animals_to_cut;
            $totals['left_to_cut'] += $leftToCut;
            $totals['cut'] += $cut;
            $totals['dead'] += $dead;
            $totals['live'] += $live;
            $totals['produced'] += $produced;
            $totals['live_weight'] += $liveWeight;

            // Yield only compares live weight of lots that actually produced meat.
            if ($produced > 0 && $liveWeight > 0) {
                $species[$speciesKey]['yield_weight'] += $liveWeight;
                $totals['yield_weight'] += $liveWeight;
            }
        }

        usort($species, fn ($a, $b) => $a['species'] <=> $b['species']);

        foreach ($species as &$row) {
            $row['produced'] = round($row['produced'], 3);
            $row['yield'] = ($row['produced'] > 0 && $row['yield_weight'] > 0)
                ? round(($row['produced'] / $row['yield_weight']) * 100, 1)
                : null;
        }
        unset($row);

        $totals['produced'] = round($totals['produced'], 3);
        $totals['yield'] = ($totals['produced'] > 0 && $totals['yield_weight'] > 0)
            ? round(($totals['produced'] / $totals['yield_weight']) * 100, 1)
            : null;

        $this->rows = $rows;
        $this->speciesRows = array_values($species);
        $this->totals = $totals;
    }
}
