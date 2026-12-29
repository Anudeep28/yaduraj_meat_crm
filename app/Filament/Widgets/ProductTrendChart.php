<?php

namespace App\Filament\Widgets;

use App\Models\DailySale;
use App\Models\Product;
use App\Support\ChartTheme;
use App\Support\StoreScope;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;

class ProductTrendChart extends ChartWidget
{
    protected static ?string $description = 'Daily sales value (₹) by product, stacked by day.';

    protected static ?string $maxHeight = '280px';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 6;

    public ?string $filter = '14d';

    public function getHeading(): ?string
    {
        return 'Product sales trend — last '.$this->rangeDays().' days';
    }

    protected function getFilters(): ?array
    {
        return [
            '7d' => 'Last 7 days',
            '14d' => 'Last 14 days',
            '30d' => 'Last 30 days',
        ];
    }

    protected function getOptions(): RawJs
    {
        return ChartTheme::stackedCurrencyBar();
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $rangeDays = $this->rangeDays();
        $today = now()->startOfDay();

        $query = DailySale::query()
            ->whereDate('sale_date', '>=', $today->copy()->subDays($rangeDays - 1)->toDateString())
            ->whereDate('sale_date', '<=', $today->toDateString());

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

        for ($i = $rangeDays - 1; $i >= 0; $i--) {
            $day = $today->copy()->subDays($i);
            $days[] = $day->toDateString();
            $labels[] = $day->format('d M');
        }

        $colors = ChartTheme::PALETTE;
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
                'borderColor' => ChartTheme::PAPER,
                'borderWidth' => 1,
                'borderRadius' => 3,
                'borderSkipped' => false,
                'stack' => 'product-sales',
                'barPercentage' => 0.82,
                'categoryPercentage' => 0.74,
            ];

            $index++;
        }

        if ($datasets === []) {
            $datasets[] = [
                'label' => 'No sales',
                'data' => array_fill(0, $rangeDays, 0),
                'backgroundColor' => '#c9963c',
                'stack' => 'product-sales',
            ];
        }

        return [
            'datasets' => $datasets,
            'labels' => $labels,
        ];
    }

    protected function rangeDays(): int
    {
        return match ($this->filter) {
            '7d' => 7,
            '30d' => 30,
            default => 14,
        };
    }
}
