<?php

namespace App\Filament\Widgets;

use App\Services\InventoryService;
use App\Support\StoreScope;
use Filament\Widgets\ChartWidget;

class StockHealthChart extends ChartWidget
{
    protected static ?string $heading = 'Stock health';

    protected static ?string $description = 'Products by stock status.';

    protected static ?string $maxHeight = '260px';

    protected int|string|array $columnSpan = 1;

    protected static ?int $sort = 4;

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $scope = StoreScope::lockedStoreId() ? (string) StoreScope::lockedStoreId() : 'all';

        $rows = InventoryService::stockRows($scope, false);

        $counts = ['ok' => 0, 'low' => 0, 'out' => 0];
        foreach ($rows as $row) {
            $counts[$row['status']]++;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Products',
                    'data' => [$counts['ok'], $counts['low'], $counts['out']],
                    'backgroundColor' => ['#2f7d5b', '#c9963c', '#c0392b'],
                    'borderColor' => '#ffffff',
                    'borderWidth' => 2,
                ],
            ],
            'labels' => ['Healthy', 'Low', 'Out of stock'],
        ];
    }
}
