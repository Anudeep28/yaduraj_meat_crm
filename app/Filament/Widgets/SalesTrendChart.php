<?php

namespace App\Filament\Widgets;

use App\Models\DailySale;
use App\Support\ChartTheme;
use App\Support\StoreScope;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;

class SalesTrendChart extends ChartWidget
{
    protected static ?string $description = 'Daily sales value (₹) for the selected scope.';

    protected static ?string $maxHeight = '260px';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 2;

    public ?string $filter = '14d';

    public function getHeading(): ?string
    {
        return 'Sales trend — last '.$this->rangeDays().' days';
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
        return ChartTheme::currencyLine();
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $days = $this->rangeDays();
        $today = now()->startOfDay();

        $query = DailySale::query()
            ->whereDate('sale_date', '>=', $today->copy()->subDays($days - 1)->toDateString())
            ->whereDate('sale_date', '<=', $today->toDateString());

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

        for ($i = $days - 1; $i >= 0; $i--) {
            $day = $today->copy()->subDays($i);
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
                    'pointHoverRadius' => 5,
                    'pointBorderWidth' => 2,
                ],
            ],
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
