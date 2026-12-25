<?php

namespace App\Filament\Widgets;

use App\Models\DailySale;
use App\Models\Product;
use App\Support\StoreScope;
use Filament\Widgets\ChartWidget;

class ProductSalesChart extends ChartWidget
{
    protected static ?string $heading = 'Sales by product — this month';

    protected static ?string $description = 'Sales value (₹) per product for the selected scope.';

    protected static ?string $maxHeight = '260px';

    protected int|string|array $columnSpan = 1;

    protected static ?int $sort = 5;

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $query = DailySale::query()
            ->whereDate('sale_date', '>=', now()->startOfMonth()->toDateString())
            ->whereDate('sale_date', '<=', now()->endOfMonth()->toDateString());

        if ($storeId = StoreScope::lockedStoreId()) {
            $query->where('store_id', $storeId);
        }

        $totals = $query
            ->selectRaw('product_id, SUM(amount) as total')
            ->groupBy('product_id')
            ->pluck('total', 'product_id');

        $names = Product::query()
            ->whereIn('id', $totals->keys()->all())
            ->orderBy('name')
            ->pluck('name', 'id');

        $labels = [];
        $values = [];

        foreach ($names as $id => $name) {
            $labels[] = $name;
            $values[] = round((float) ($totals[$id] ?? 0), 2);
        }

        if ($labels === []) {
            $labels = ['No sales'];
            $values = [0];
        }

        return [
            'datasets' => [
                [
                    'label' => 'Sales (₹)',
                    'data' => $values,
                    'backgroundColor' => ['#7a1e2b', '#c9963c', '#2f7d5b', '#6d4c3d', '#c0392b', '#386694'],
                    'borderRadius' => 6,
                ],
            ],
            'labels' => $labels,
        ];
    }
}
