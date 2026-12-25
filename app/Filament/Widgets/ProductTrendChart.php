<?php

namespace App\Filament\Widgets;

use App\Models\DailySale;
use App\Models\Product;
use App\Support\StoreScope;
use Filament\Widgets\ChartWidget;

class ProductTrendChart extends ChartWidget
{
    protected static ?string $heading = 'Product sales trend — last 14 days';

    protected static ?string $description = 'Daily sales value (₹) by product.';

    protected static ?string $maxHeight = '280px';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 6;

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $query = DailySale::query()
            ->whereDate('sale_date', '>=', now()->subDays(13)->toDateString())
            ->whereDate('sale_date', '<=', now()->toDateString());

        if ($storeId = StoreScope::lockedStoreId()) {
            $query->where('store_id', $storeId);
        }

        $rows = $query
            ->selectRaw('sale_date, product_id, SUM(amount) as total')
            ->groupBy('sale_date', 'product_id')
            ->get();

        $products = Product::query()
            ->whereIn('id', $rows->pluck('product_id')->unique()->all())
            ->orderBy('name')
            ->get(['id', 'name']);

        $labels = [];
        $days = [];

        for ($i = 13; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $days[] = $day->toDateString();
            $labels[] = $day->format('d M');
        }

        $colors = ['#7a1e2b', '#c9963c', '#2f7d5b', '#6d4c3d', '#c0392b', '#386694'];
        $datasets = [];
        $index = 0;

        foreach ($products as $product) {
            $map = $rows
                ->where('product_id', $product->id)
                ->mapWithKeys(fn ($row) => [substr((string) $row->sale_date, 0, 10) => (float) $row->total]);

            $data = [];
            foreach ($days as $day) {
                $data[] = round((float) ($map[$day] ?? 0), 2);
            }

            $datasets[] = [
                'label' => $product->name,
                'data' => $data,
                'backgroundColor' => $colors[$index % count($colors)],
                'borderRadius' => 4,
            ];

            $index++;
        }

        if ($datasets === []) {
            $datasets[] = [
                'label' => 'No sales',
                'data' => array_fill(0, 14, 0),
                'backgroundColor' => '#c9963c',
            ];
        }

        return [
            'datasets' => $datasets,
            'labels' => $labels,
        ];
    }
}
