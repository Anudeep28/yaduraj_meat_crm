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
            $toCut = $lot->toCut();
            // Live weight of the animals actually cut (apportioned by animals cut).
            $liveUsed = ($liveWeight > 0 && (int) $lot->animal_count > 0)
                ? $liveWeight * min(1, $cut / max(1, (int) $lot->animal_count))
                : 0.0;

            $rows[] = [
                'id' => $lot->id,
                'code' => $lot->code,
                'species' => $speciesLabel,
                'purpose' => $lot->purposeLabel(),
                'purpose_key' => $lot->purpose,
                'parts' => implode(', ', $lot->cutPartLabels()) ?: '—',
                'animals' => (int) $lot->animal_count,
                'to_cut' => $toCut,
                'left_to_cut' => $toCut,
                'cut' => $cut,
                'dead' => $dead,
                'live' => $live,
                'produced' => $produced,
                'yield' => $yield,
                'status' => $lot->stateLabel(),
                'status_key' => $lot->stateKey(),
                'status_color' => $lot->stateColor(),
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
            $species[$speciesKey]['to_cut'] += $toCut;
            $species[$speciesKey]['left_to_cut'] += $toCut;
            $species[$speciesKey]['cut'] += $cut;
            $species[$speciesKey]['dead'] += $dead;
            $species[$speciesKey]['live'] += $live;
            $species[$speciesKey]['produced'] += $produced;
            $species[$speciesKey]['live_weight'] += $liveWeight;

            $totals['lots']++;
            $totals['animals'] += (int) $lot->animal_count;
            $totals['to_cut'] += $toCut;
            $totals['left_to_cut'] += $toCut;
            $totals['cut'] += $cut;
            $totals['dead'] += $dead;
            $totals['live'] += $live;
            $totals['produced'] += $produced;
            $totals['live_weight'] += $liveWeight;

            // Yield compares produced kg with the live weight of the animals actually cut.
            if ($produced > 0 && $liveUsed > 0) {
                $species[$speciesKey]['yield_weight'] += $liveUsed;
                $totals['yield_weight'] += $liveUsed;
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
