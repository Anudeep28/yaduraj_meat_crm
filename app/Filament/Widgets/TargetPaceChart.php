<?php

namespace App\Filament\Widgets;

use App\Models\DailySale;
use App\Models\SalesTarget;
use App\Support\ChartTheme;
use App\Support\StoreScope;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;

class TargetPaceChart extends ChartWidget
{
    protected static ?string $heading = 'Target pace — this month';

    protected static ?string $description = 'Cumulative sales (₹) vs the pace needed to hit this month\'s target.';

    protected static ?string $maxHeight = '280px';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 8;

    protected function getOptions(): RawJs
    {
        return ChartTheme::currencyLine(true);
    }

    public static function canView(): bool
    {
        $query = SalesTarget::query()->whereDate('month', now()->startOfMonth()->toDateString());

        if ($locked = StoreScope::lockedStoreId()) {
            $query->where('store_id', $locked);
        }

        return (float) $query->sum('target_amount') > 0;
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $monthStart = now()->startOfMonth();
        $daysInMonth = now()->daysInMonth;
        $today = min(now()->day, $daysInMonth);
        $storeId = StoreScope::lockedStoreId();

        $targetQuery = SalesTarget::query()->whereDate('month', $monthStart->toDateString());

        if ($storeId) {
            $targetQuery->where('store_id', $storeId);
        }

        $target = (float) $targetQuery->sum('target_amount');

        $sales = DailySale::query()
            ->whereDate('sale_date', '>=', $monthStart->toDateString())
            ->whereDate('sale_date', '<=', now()->toDateString())
            ->when($storeId, fn ($q) => $q->where('store_id', $storeId))
            ->selectRaw('sale_date, SUM(amount) as total')
            ->groupBy('sale_date')
            ->pluck('total', 'sale_date')
            ->mapWithKeys(fn ($total, $date) => [substr((string) $date, 0, 10) => (float) $total]);

        $labels = [];
        $actual = [];
        $pace = [];
        $cumulative = 0.0;
        $dailyPace = $daysInMonth > 0 ? $target / $daysInMonth : 0.0;

        for ($day = 1; $day <= $today; $day++) {
            $date = $monthStart->copy()->day($day)->toDateString();
            $cumulative += (float) ($sales[$date] ?? 0);

            $labels[] = (string) $day;
            $actual[] = round($cumulative, 2);
            $pace[] = round($dailyPace * $day, 2);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Actual (cumulative)',
                    'data' => $actual,
                    'borderColor' => '#7a1e2b',
                    'backgroundColor' => 'rgba(122, 30, 43, 0.10)',
                    'fill' => true,
                    'tension' => 0.3,
                    'pointRadius' => 2,
                    'pointBackgroundColor' => '#7a1e2b',
                ],
                [
                    'label' => 'Target pace',
                    'data' => $pace,
                    'borderColor' => '#c9963c',
                    'backgroundColor' => 'rgba(201, 150, 60, 0.06)',
                    'borderDash' => [6, 4],
                    'fill' => false,
                    'tension' => 0,
                    'pointRadius' => 0,
                ],
            ],
            'labels' => $labels,
        ];
    }
}
