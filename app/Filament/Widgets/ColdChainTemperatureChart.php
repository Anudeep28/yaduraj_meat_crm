<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\TemperatureLogResource;
use App\Models\TemperatureLog;
use App\Support\ChartTheme;
use Carbon\Carbon;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;

class ColdChainTemperatureChart extends ChartWidget
{
    protected static ?string $heading = 'Cold-chain temperatures — last 14 days';

    protected static ?string $maxHeight = '300px';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 9;

    public static function canView(): bool
    {
        return TemperatureLogResource::canViewAny()
            && TemperatureLog::query()
                ->whereNotNull('logged_at')
                ->where('logged_at', '>=', now()->subDays(13)->startOfDay())
                ->exists();
    }

    public function getDescription(): ?string
    {
        return 'Readings by location; the shaded band is the safe range '
            .self::temperatureLabel(TemperatureLog::SAFE_MIN_C)
            .' to '.self::temperatureLabel(TemperatureLog::SAFE_MAX_C)
            .'. Red points are excursions.';
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): RawJs
    {
        return ChartTheme::temperatureLine(TemperatureLog::SAFE_MIN_C, TemperatureLog::SAFE_MAX_C);
    }

    protected function getData(): array
    {
        $logs = TemperatureLog::query()
            ->whereNotNull('logged_at')
            ->where('logged_at', '>=', now()->subDays(13)->startOfDay())
            ->orderBy('logged_at')
            ->orderBy('id')
            ->get();

        $keys = $logs
            ->map(fn (TemperatureLog $log): string => $log->logged_at->format('Y-m-d H:i'))
            ->unique()
            ->sort()
            ->values();

        $labels = $keys
            ->map(fn (string $key): string => Carbon::createFromFormat('Y-m-d H:i', $key)->format('d M · H:i'))
            ->all();

        $byLocation = $logs
            ->groupBy(fn (TemperatureLog $log): string => $log->location ?: 'other')
            ->map(fn ($group) => $group->keyBy(fn (TemperatureLog $log): string => $log->logged_at->format('Y-m-d H:i')));

        $colors = [
            'cold_room' => '#386694',
            'plant_chiller' => '#7a1e2b',
            'vehicle' => '#c9963c',
            'store_chiller' => '#2f7d5b',
            'other' => '#6d4c3d',
        ];
        $fallbackColors = ['#6d4c3d', '#c0392b', '#8b6f5b', '#386694'];
        $locationKeys = array_values(array_unique(array_merge(
            array_keys(TemperatureLog::LOCATIONS),
            $byLocation->keys()->all(),
        )));
        $datasets = [];
        $fallbackIndex = 0;

        foreach ($locationKeys as $location) {
            $locationLogs = $byLocation->get($location);

            if (! $locationLogs) {
                continue;
            }

            $color = $colors[$location] ?? $fallbackColors[$fallbackIndex++ % count($fallbackColors)];
            $values = [];
            $pointColors = [];
            $pointRadii = [];

            foreach ($keys as $key) {
                $log = $locationLogs->get($key);

                if (! $log) {
                    $values[] = null;
                    $pointColors[] = $color;
                    $pointRadii[] = 0;

                    continue;
                }

                $value = round((float) $log->temperature_c, 2);
                $values[] = $value;
                $pointColors[] = $log->isExcursion() ? ChartTheme::DANGER : $color;
                $pointRadii[] = $log->isExcursion() ? 5.5 : 3.5;
            }

            $datasets[] = [
                'label' => TemperatureLog::locationLabelFor($location),
                'data' => $values,
                'borderColor' => $color,
                'backgroundColor' => $color,
                'borderWidth' => 2.25,
                'tension' => 0.32,
                'spanGaps' => true,
                'fill' => false,
                'pointBackgroundColor' => $pointColors,
                'pointBorderColor' => ChartTheme::PAPER,
                'pointBorderWidth' => 2,
                'pointRadius' => $pointRadii,
                'pointHoverRadius' => 6,
                'pointHitRadius' => 14,
            ];
        }

        return [
            'datasets' => $datasets,
            'labels' => $labels,
        ];
    }

    protected static function temperatureLabel(float $temperature): string
    {
        return str_replace('-', '−', number_format($temperature, 0)).'°C';
    }
}
