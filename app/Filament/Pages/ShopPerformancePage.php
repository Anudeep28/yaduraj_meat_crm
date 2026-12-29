<?php

namespace App\Filament\Pages;

use App\Models\DailySale;
use App\Models\Product;
use App\Models\SalesTarget;
use App\Models\StockAdjustment;
use App\Models\Store;
use App\Services\InventoryService;
use App\Support\StoreScope;
use Carbon\Carbon;
use Filament\Pages\Page;

class ShopPerformancePage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationGroup = 'Reports';

    protected static ?string $navigationLabel = 'Shop Performance';

    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.pages.shop-performance';

    public function getTitle(): string
    {
        return 'Shop Performance';
    }

    public array $shopRows = [];

    public array $productRows = [];

    public array $totals = ['kg' => 0.0, 'amount' => 0.0, 'avg_rate' => 0.0];

    public array $wastage = ['kg' => 0.0, 'value' => 0.0];

    public array $perShopRows = [];

    public array $customerRows = [];

    public array $targetRows = [];

    public string $periodFrom = '';

    public string $periodTo = '';

    public ?int $selectedStoreId = null;

    public array $storeOptions = [];

    public bool $locked = false;

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['admin', 'plant-manager', 'shop-manager']) ?? false;
    }

    public function mount(): void
    {
        $from = (string) (request()->query('from') ?: now()->startOfMonth()->toDateString());
        $to = (string) (request()->query('to') ?: now()->toDateString());

        $queryStore = request()->query('store_id');
        $storeId = ($queryStore !== null && $queryStore !== '') ? (int) $queryStore : null;

        $this->locked = StoreScope::isLocked();
        if ($this->locked) {
            $storeId = StoreScope::lockedStoreId();
        }

        $this->periodFrom = $from;
        $this->periodTo = $to;
        $this->selectedStoreId = $storeId;
        $this->storeOptions = $this->locked ? [] : Store::orderBy('name')->pluck('name', 'id')->all();

        $this->refreshReport($from, $to, $storeId);
    }

    protected function refreshReport(string $from, string $to, ?int $storeId): void
    {
        $base = DailySale::query()
            ->whereDate('sale_date', '>=', $from)
            ->whereDate('sale_date', '<=', $to)
            ->when($storeId, fn ($q) => $q->where('store_id', $storeId));

        $shopMap = Store::pluck('name', 'id');
        $shopCodes = Store::pluck('code', 'id');

        $this->shopRows = (clone $base)
            ->selectRaw('store_id, SUM(quantity_kg) as total_kg, SUM(amount) as total_amount, COUNT(*) as entries')
            ->groupBy('store_id')
            ->get()
            ->map(function ($row) use ($shopMap, $shopCodes) {
                $kg = (float) $row->total_kg;
                $amount = (float) $row->total_amount;

                return [
                    'shop' => $shopMap[$row->store_id] ?? '—',
                    'code' => $shopCodes[$row->store_id] ?? '',
                    'total_kg' => $kg,
                    'total_amount' => $amount,
                    'avg_rate' => $kg > 0 ? $amount / $kg : 0.0,
                    'entries' => (int) $row->entries,
                ];
            })
            ->sortByDesc('total_amount')
            ->values()
            ->all();

        $productMap = Product::pluck('name', 'id');

        $this->productRows = (clone $base)
            ->selectRaw('product_id, SUM(quantity_kg) as total_kg, SUM(amount) as total_amount')
            ->groupBy('product_id')
            ->get()
            ->map(function ($row) use ($productMap) {
                $kg = (float) $row->total_kg;
                $amount = (float) $row->total_amount;

                return [
                    'product' => $productMap[$row->product_id] ?? '—',
                    'total_kg' => $kg,
                    'total_amount' => $amount,
                    'avg_rate' => $kg > 0 ? $amount / $kg : 0.0,
                ];
            })
            ->sortByDesc('total_amount')
            ->values()
            ->all();

        $totalKg = array_sum(array_column($this->shopRows, 'total_kg'));
        $totalAmount = array_sum(array_column($this->shopRows, 'total_amount'));

        $this->totals = [
            'kg' => round($totalKg, 3),
            'amount' => round($totalAmount, 2),
            'avg_rate' => $totalKg > 0 ? round($totalAmount / $totalKg, 2) : 0.0,
        ];

        // Shrinkage: wastage / spoilage / damage / count decreases in the period.
        $adjustments = StockAdjustment::query()
            ->whereIn('type', ['wastage', 'spoilage', 'damage', 'count_decrease'])
            ->whereDate('adjusted_at', '>=', $from)
            ->whereDate('adjusted_at', '<=', $to)
            ->when($storeId, fn ($q) => $q->where('store_id', $storeId))
            ->with('product')
            ->get();

        $wasteKg = (float) $adjustments->sum('quantity_kg');
        $wasteValue = (float) $adjustments->sum(fn ($adjustment) => (float) $adjustment->quantity_kg * (float) ($adjustment->product?->default_price ?? 0));

        $this->wastage = [
            'kg' => round($wasteKg, 3),
            'value' => round($wasteValue, 2),
        ];

        // Per-shop P&L-style summary: sales, wastage, net value, current stock value.
        $wastageByStore = $adjustments->groupBy('store_id')->map(fn ($rows) => [
            'kg' => (float) $rows->sum('quantity_kg'),
            'value' => (float) $rows->sum(fn ($adj) => (float) $adj->quantity_kg * (float) ($adj->product?->default_price ?? 0)),
        ]);

        $salesByStore = DailySale::query()
            ->whereDate('sale_date', '>=', $from)
            ->whereDate('sale_date', '<=', $to)
            ->when($storeId, fn ($q) => $q->where('store_id', $storeId))
            ->selectRaw('store_id, SUM(quantity_kg) as kg, SUM(amount) as amount')
            ->groupBy('store_id')
            ->get()
            ->keyBy('store_id');

        $productPrices = Product::pluck('default_price', 'id');

        $shops = Store::shops()
            ->when($storeId, fn ($q) => $q->where('id', $storeId))
            ->orderBy('name')
            ->pluck('name', 'id');

        $perShopRows = [];

        foreach ($shops as $id => $name) {
            $salesRow = $salesByStore[$id] ?? null;
            $waste = $wastageByStore[$id] ?? ['kg' => 0.0, 'value' => 0.0];

            $stockRows = InventoryService::stockRows((string) $id, false);
            $stockValue = 0.0;
            $lowItems = 0;

            foreach ($stockRows as $row) {
                $stockValue += $row['balance'] * (float) ($productPrices[$row['product_id']] ?? 0);

                if (in_array($row['status'], ['low', 'out'], true)) {
                    $lowItems++;
                }
            }

            $salesAmount = (float) ($salesRow->amount ?? 0);
            $wasteValueShop = (float) $waste['value'];

            $perShopRows[] = [
                'shop' => $name,
                'sales' => $salesAmount,
                'wastage_kg' => (float) $waste['kg'],
                'wastage_value' => $wasteValueShop,
                'net' => max(0.0, $salesAmount - $wasteValueShop),
                'wastage_pct' => $salesAmount > 0 ? ($wasteValueShop / $salesAmount) * 100 : 0.0,
                'stock_value' => round($stockValue, 2),
                'low_items' => $lowItems,
            ];
        }

        $this->perShopRows = $perShopRows;

        // Top customers (named sales only) for the selected period/scope.
        $customers = DailySale::query()
            ->whereDate('sale_date', '>=', $from)
            ->whereDate('sale_date', '<=', $to)
            ->when($storeId, fn ($q) => $q->where('store_id', $storeId))
            ->whereNotNull('customer_name')
            ->where('customer_name', '!=', '')
            ->selectRaw('customer_name, COUNT(*) as entries, SUM(quantity_kg) as kg, SUM(amount) as amount')
            ->groupBy('customer_name')
            ->orderByDesc('amount')
            ->limit(10)
            ->get();

        $this->customerRows = $customers->map(function ($row) use ($totalAmount) {
            $amount = (float) $row->amount;
            $kg = (float) $row->kg;

            return [
                'customer' => $row->customer_name,
                'entries' => (int) $row->entries,
                'kg' => $kg,
                'amount' => $amount,
                'avg_rate' => $kg > 0 ? $amount / $kg : 0.0,
                'share' => $totalAmount > 0 ? ($amount / $totalAmount) * 100 : 0.0,
            ];
        })->all();

        // Monthly sales targets for the month containing the period end.
        $targetMonth = Carbon::parse($to)->startOfMonth();

        $targets = SalesTarget::query()
            ->whereDate('month', $targetMonth->toDateString())
            ->when($storeId, fn ($q) => $q->where('store_id', $storeId))
            ->with('store')
            ->get();

        $monthSales = DailySale::query()
            ->whereDate('sale_date', '>=', $targetMonth->toDateString())
            ->whereDate('sale_date', '<=', $targetMonth->copy()->endOfMonth()->toDateString())
            ->when($storeId, fn ($q) => $q->where('store_id', $storeId))
            ->selectRaw('store_id, SUM(amount) as amount')
            ->groupBy('store_id')
            ->pluck('amount', 'store_id');

        $targetRows = [];

        $daysInMonth = $targetMonth->daysInMonth;
        $isCurrentMonth = $targetMonth->isSameMonth(now());
        $isPastMonth = $targetMonth->lt(now()->startOfMonth());
        $daysElapsed = $isCurrentMonth ? min(now()->day, $daysInMonth) : ($isPastMonth ? $daysInMonth : 0);
        $daysRemaining = max(0, $daysInMonth - $daysElapsed);

        foreach ($targets as $target) {
            $targetAmount = (float) $target->target_amount;
            $actual = (float) ($monthSales[$target->store_id] ?? 0);
            $projected = $daysElapsed > 0 ? ($actual / $daysElapsed) * $daysInMonth : 0.0;
            $neededPerDay = $daysRemaining > 0 ? max(0.0, ($targetAmount - $actual) / $daysRemaining) : 0.0;

            $targetRows[] = [
                'shop' => $target->store?->name ?? '—',
                'month' => $targetMonth->format('F Y'),
                'target' => $targetAmount,
                'actual' => $actual,
                'achievement' => $targetAmount > 0 ? ($actual / $targetAmount) * 100 : 0.0,
                'projected' => $projected,
                'projected_pct' => $targetAmount > 0 ? ($projected / $targetAmount) * 100 : 0.0,
                'needed_per_day' => $neededPerDay,
                'days_remaining' => $daysRemaining,
            ];
        }

        usort($targetRows, fn ($a, $b) => $b['achievement'] <=> $a['achievement']);

        $this->targetRows = $targetRows;
    }
}
