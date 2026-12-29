<?php

namespace App\Filament\Pages;

use App\Models\DailySale;
use App\Models\Store;
use App\Services\InventoryService;
use App\Support\StoreScope;
use Filament\Pages\Page;

class DailyRegisterPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-printer';

    protected static ?string $navigationGroup = 'Sales';

    protected static ?string $navigationLabel = 'Daily Register';

    protected static ?int $navigationSort = 3;

    protected static string $view = 'filament.pages.daily-register';

    public function getTitle(): string
    {
        return 'Daily Register';
    }

    public array $rows = [];

    public array $totals = ['kg' => 0.0, 'amount' => 0.0];

    public array $shopOptions = [];

    public string $date = '';

    public string $selectedShop = 'all';

    public bool $locked = false;

    public string $scopeLabel = '';

    public string $generatedAt = '';

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['admin', 'plant-manager', 'shop-manager', 'staff']) ?? false;
    }

    public function mount(): void
    {
        $this->locked = StoreScope::isLocked();
        $this->shopOptions = $this->locked ? [] : Store::shops()->orderBy('name')->pluck('name', 'id')->all();
        $this->date = (string) (request()->query('date') ?: now()->toDateString());

        if ($this->locked) {
            $scope = (string) StoreScope::lockedStoreId();
            $this->selectedShop = $scope;
            $this->scopeLabel = Store::find(StoreScope::lockedStoreId())?->name ?? 'My shop';
        } else {
            $shop = (string) (request()->query('shop') ?: 'all');

            if ($shop !== 'all' && ! array_key_exists((int) $shop, $this->shopOptions)) {
                $shop = 'all';
            }

            $this->selectedShop = $shop;
            $this->scopeLabel = $shop === 'all' ? 'All shops' : ($this->shopOptions[(int) $shop] ?? 'Shop');
            $scope = $shop;
        }

        $query = DailySale::query()
            ->with(['product', 'store', 'creator'])
            ->whereDate('sale_date', $this->date)
            ->orderBy('store_id')
            ->orderBy('id');

        if ($scope !== 'all') {
            $query->where('store_id', (int) $scope);
        }

        $sales = $query->get();

        $this->rows = $sales->map(function ($sale) {
            $allocation = InventoryService::allocationForSale($sale);

            return [
                'store' => $sale->store?->name ?? '—',
                'product' => $sale->product?->name ?? '—',
                'batch' => $allocation['label'] ?? '—',
                'expiry' => $allocation['expiry'] ? \Carbon\Carbon::parse($allocation['expiry'])->format('d M Y') : '—',
                'quantity_kg' => (float) $sale->quantity_kg,
                'rate_per_kg' => (float) $sale->rate_per_kg,
                'amount' => (float) $sale->amount,
                'payment_mode' => $sale->payment_mode,
                'customer_name' => $sale->customer_name,
                'recorded_by' => $sale->creator?->name,
            ];
        })->all();

        $this->totals = [
            'kg' => round((float) $sales->sum('quantity_kg'), 3),
            'amount' => round((float) $sales->sum('amount'), 2),
        ];

        $this->generatedAt = now()->format('d M Y, h:i A');
    }
}
