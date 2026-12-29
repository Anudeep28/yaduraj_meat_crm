<?php

namespace App\Filament\Widgets;

use App\Models\DailySale;
use App\Models\Store;
use App\Support\ChartTheme;
use App\Support\StoreScope;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;

class SalesByShopChart extends ChartWidget
{
    protected static ?string $heading = 'Sales by shop — this month';

    protected static ?string $description = 'Share of sales value per shop.';

    protected static ?string $maxHeight = '260px';

    protected int|string|array $columnSpan = 1;

    protected static ?int $sort = 3;

    public static function canView(): bool
    {
        return ! StoreScope::isLocked();
    }

    protected function getOptions(): RawJs
    {
        return ChartTheme::currencyDoughnut();
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $totals = DailySale::query()
            ->whereDate('sale_date', '>=', now()->startOfMonth()->toDateString())
            ->whereDate('sale_date', '<=', now()->endOfMonth()->toDateString())
            ->selectRaw('store_id, SUM(amount) as total')
            ->groupBy('store_id')
            ->pluck('total', 'store_id');

        $labels = [];
        $values = [];

        foreach (Store::shops()->orderBy('name')->pluck('name', 'id') as $id => $name) {
            $labels[] = $name;
            $values[] = round((float) ($totals[$id] ?? 0), 2);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Sales (₹)',
                    'data' => $values,
                    'backgroundColor' => ChartTheme::PALETTE,
                    'borderColor' => ChartTheme::PAPER,
                    'borderWidth' => 3,
                    'hoverOffset' => 6,
                ],
            ],
            'labels' => $labels,
        ];
    }
}
