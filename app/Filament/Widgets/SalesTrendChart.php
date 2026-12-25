<?php

namespace App\Filament\Widgets;

use App\Models\DailySale;
use App\Support\StoreScope;
use Filament\Widgets\ChartWidget;

class SalesTrendChart extends ChartWidget
{
    protected static ?string $heading = 'Sales trend — last 14 days';

    protected static ?string $description = 'Daily sales value (₹) for the selected scope.';

    protected static ?string $maxHeight = '260px';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 2;

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $query = DailySale::query()
            ->whereDate('sale_date', '>=', now()->subDays(13)->toDateString())
            ->whereDate('sale_date', '<=', now()->toDateString());

        if ($storeId = StoreScope::lockedStoreId()) {
            $query->where('store_id', $storeId);
        }

        $sums = $query
            ->selectRaw('sale_date, SUM(amount) as total')
            ->groupBy('sale_date')
            ->pluck('total', 'sale_date')
            ->mapWithKeys(fn ($total, $date) => [substr((string) $date, 0, 10) => (float) $total]);

        $labels = [];
        $values = [];

        for ($i = 13; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $labels[] = $day->format('d M');
            $values[] = round((float) ($sums[$day->toDateString()] ?? 0), 2);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Sales (₹)',
                    'data' => $values,
                    'borderColor' => '#7a1e2b',
                    'backgroundColor' => 'rgba(122, 30, 43, 0.12)',
                    'fill' => true,
                    'tension' => 0.35,
                    'pointBackgroundColor' => '#c9963c',
                    'pointBorderColor' => '#7a1e2b',
                    'pointRadius' => 3,
                ],
            ],
            'labels' => $labels,
        ];
    }
}
