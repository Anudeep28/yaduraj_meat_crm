<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\ShopPerformancePage;
use App\Filament\Pages\StockPage;
use App\Filament\Resources\DailySaleResource;
use App\Models\DailySale;
use App\Services\InventoryService;
use App\Support\DailySalesSeries;
use App\Support\StoreScope;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ShopStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    public static function canView(): bool
    {
        return StoreScope::isLocked();
    }

    protected function getStats(): array
    {
        $storeId = StoreScope::lockedStoreId();

        $todayQuery = DailySale::query()
            ->where('store_id', $storeId)
            ->whereDate('sale_date', today());
        $todayAmount = (float) (clone $todayQuery)->sum('amount');
        $todayKg = (float) (clone $todayQuery)->sum('quantity_kg');

        $monthQuery = DailySale::query()
            ->where('store_id', $storeId)
            ->whereDate('sale_date', '>=', now()->startOfMonth())
            ->whereDate('sale_date', '<=', now()->endOfMonth());
        $monthAmount = (float) (clone $monthQuery)->sum('amount');
        $monthKg = (float) (clone $monthQuery)->sum('quantity_kg');
        $avgRate = $monthKg > 0 ? $monthAmount / $monthKg : 0.0;
        $todaySparkline = DailySalesSeries::totals($storeId, now()->subDays(6)->startOfDay(), now());
        $monthSparkline = DailySalesSeries::totals($storeId, now()->startOfMonth(), now());

        $restockCount = count(array_filter(
            InventoryService::stockRows($storeId ? (string) $storeId : 'all', false),
            fn ($row) => in_array($row['status'], ['low', 'out'], true)
        ));

        return [
            Stat::make("Today's sales", '₹'.number_format($todayAmount, 2))
                ->description(number_format($todayKg, 3).' kg sold')
                ->icon('heroicon-m-banknotes')
                ->color('primary')
                ->url(DailySaleResource::getUrl('index'))
                ->chart($todaySparkline)
                ->chartColor('primary'),

            Stat::make('This month', '₹'.number_format($monthAmount, 2))
                ->description(number_format($monthKg, 3).' kg sold')
                ->icon('heroicon-m-chart-bar')
                ->color('primary')
                ->url(ShopPerformancePage::getUrl())
                ->chart($monthSparkline)
                ->chartColor('primary'),

            Stat::make('Avg rate (month)', '₹'.number_format($avgRate, 2).'/kg')
                ->description('Weighted by kg sold')
                ->icon('heroicon-m-currency-rupee'),

            Stat::make('Restock needed', (string) $restockCount)
                ->description($restockCount > 0 ? 'Items low / out at your shop' : 'Stock levels healthy')
                ->icon('heroicon-m-exclamation-triangle')
                ->color($restockCount > 0 ? 'warning' : 'success')
                ->url(StockPage::getUrl(['only_low' => 1])),
        ];
    }
}
