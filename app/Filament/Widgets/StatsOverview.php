<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\AnimalStockPage;
use App\Filament\Pages\StockPage;
use App\Models\DailySale;
use App\Models\Lot;
use App\Models\Product;
use App\Models\Recall;
use App\Models\SalesTarget;
use App\Models\Store;
use App\Services\InventoryService;
use App\Support\DailySalesSeries;
use App\Support\StoreScope;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    public static function canView(): bool
    {
        return ! StoreScope::isLocked();
    }

    protected function getStats(): array
    {
        $restockAlerts = count(array_filter(
            InventoryService::stockRows('all', false),
            fn ($row) => in_array($row['status'], ['low', 'out'], true)
        ));

        $monthStart = now()->startOfMonth();
        $monthTarget = (float) SalesTarget::query()->whereDate('month', $monthStart->toDateString())->sum('target_amount');
        $monthSales = (float) DailySale::query()
            ->whereDate('sale_date', '>=', $monthStart->toDateString())
            ->whereDate('sale_date', '<=', $monthStart->copy()->endOfMonth()->toDateString())
            ->sum('amount');
        $targetAchievement = $monthTarget > 0 ? ($monthSales / $monthTarget) * 100 : 0.0;
        $monthSparkline = DailySalesSeries::totals(null, $monthStart, now());

        $animalLots = Lot::query()->withAnimalStock()->get();
        $liveAnimals = (int) $animalLots->sum(fn (Lot $lot) => $lot->remainingAnimals());
        $animalsToCut = (int) $animalLots->sum(fn (Lot $lot) => $lot->toCut());
        $activeAnimalLots = $animalLots->filter(fn (Lot $lot) => $lot->remainingAnimals() > 0)->count();
        $openRecalls = Recall::whereIn('status', ['open', 'investigating'])->count();

        return [
            Stat::make('Month target', $monthTarget > 0 ? number_format($targetAchievement, 1).'%' : 'No target set')
                ->description($monthTarget > 0 ? '₹'.number_format($monthSales, 0).' of ₹'.number_format($monthTarget, 0).' target' : 'Set targets in Sales → Sales Targets')
                ->color($monthTarget > 0 && $targetAchievement >= 100 ? 'success' : 'gray')
                ->icon('heroicon-m-flag')
                ->chart($monthSparkline)
                ->chartColor('primary'),
            Stat::make('Live animals', number_format($liveAnimals))
                ->description($activeAnimalLots.' active animal lot(s) · '.$animalsToCut.' to cut')
                ->color($liveAnimals > 0 ? 'success' : 'gray')
                ->icon('heroicon-m-circle-stack')
                ->url(AnimalStockPage::getUrl()),
            Stat::make('Products', Product::where('is_active', true)->count())
                ->icon('heroicon-m-tag'),
            Stat::make('Stores', Store::where('is_active', true)->count())
                ->icon('heroicon-m-building-storefront'),
            Stat::make('Open recalls', $openRecalls)
                ->description($openRecalls > 0 ? 'Requires attention' : 'None open')
                ->color($openRecalls > 0 ? 'danger' : 'gray')
                ->icon('heroicon-m-exclamation-triangle'),
            Stat::make('Restock alerts', (string) $restockAlerts)
                ->description($restockAlerts > 0 ? 'Low / out at shops' : 'All shops stocked')
                ->color($restockAlerts > 0 ? 'warning' : 'success')
                ->icon('heroicon-m-exclamation-triangle')
                ->url(StockPage::getUrl(['shop' => 'all', 'only_low' => 1])),
        ];
    }
}
