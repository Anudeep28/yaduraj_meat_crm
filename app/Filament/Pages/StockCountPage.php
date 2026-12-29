<?php

namespace App\Filament\Pages;

use App\Models\StockAdjustment;
use App\Models\Store;
use App\Services\InventoryService;
use App\Support\StoreScope;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class StockCountPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?string $navigationGroup = 'Inventory';

    protected static ?string $navigationLabel = 'Stock Count';

    protected static ?int $navigationSort = 6;

    protected static string $view = 'filament.pages.stock-count';

    public function getTitle(): string
    {
        return 'Stock Count';
    }

    public array $rows = [];

    public array $counts = [];

    public array $shopOptions = [];

    public array $history = [];

    public string $selectedShop = '';

    public bool $locked = false;

    public string $scopeLabel = '';

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['admin', 'plant-manager', 'shop-manager']) ?? false;
    }

    public function mount(): void
    {
        $this->locked = StoreScope::isLocked();
        $this->shopOptions = $this->locked ? [] : Store::shops()->orderBy('name')->pluck('name', 'id')->all() + ['plant' => 'Plant / Warehouse'];

        if ($this->locked) {
            $this->selectedShop = (string) StoreScope::lockedStoreId();
        } else {
            $shop = (string) (request()->query('shop') ?: array_key_first($this->shopOptions));

            if (! array_key_exists($shop, $this->shopOptions)) {
                $shop = (string) array_key_first($this->shopOptions);
            }

            $this->selectedShop = $shop;
        }

        $this->loadCounts();
    }

    public function updatedSelectedShop(): void
    {
        $this->loadCounts();
    }

    public function loadCounts(): void
    {
        $scope = $this->selectedShop ?: 'all';
        $this->rows = InventoryService::stockRows($scope, false);

        $this->scopeLabel = match (true) {
            $this->locked => Store::find(StoreScope::lockedStoreId())?->name ?? 'My shop',
            $scope === 'plant' => 'Plant / Warehouse',
            default => $this->shopOptions[(int) $scope] ?? 'Shop',
        };

        // Blank by default: only rows the user actually counts are adjusted.
        $this->counts = [];
        foreach ($this->rows as $row) {
            $this->counts[$row['product_id']] = '';
        }

        // Recent count adjustments for this scope.
        $storeId = $scope === 'plant' ? null : (int) $scope;
        $historyQuery = StockAdjustment::query()
            ->with(['product', 'creator'])
            ->whereIn('type', ['count_increase', 'count_decrease'])
            ->where('notes', 'Physical stock count')
            ->orderByDesc('adjusted_at')
            ->orderByDesc('id')
            ->limit(10);

        if ($storeId === null) {
            $historyQuery->whereNull('store_id');
        } else {
            $historyQuery->where('store_id', $storeId);
        }

        $this->history = $historyQuery->get()->map(fn ($adjustment) => [
            'date' => $adjustment->adjusted_at?->format('d M Y, h:i A') ?? '',
            'product' => $adjustment->product?->name ?? '—',
            'type' => $adjustment->type,
            'quantity' => (float) $adjustment->quantity_kg,
            'by' => $adjustment->creator?->name ?? '—',
        ])->all();
    }

    public function save(): void
    {
        $storeId = $this->selectedShop === 'plant' ? null : (int) $this->selectedShop;
        $posted = 0;

        foreach ($this->rows as $row) {
            $value = $this->counts[$row['product_id']] ?? null;

            if ($value === null || $value === '' || ! is_numeric($value)) {
                continue;
            }

            $physical = round((float) $value, 3);
            $system = (float) $row['balance'];
            $diff = round($physical - $system, 3);

            if (abs($diff) < 0.0005) {
                continue;
            }

            StockAdjustment::create([
                'store_id' => $storeId,
                'product_id' => $row['product_id'],
                'type' => $diff > 0 ? 'count_increase' : 'count_decrease',
                'quantity_kg' => abs($diff),
                'notes' => 'Physical stock count',
                'adjusted_at' => now(),
                'created_by' => auth()->id(),
            ]);

            $posted++;
        }

        $scopeLabel = $this->scopeLabel;

        $this->loadCounts();

        try {
            if ($posted > 0) {
                Notification::make()
                    ->title('Stock count posted')
                    ->body($posted.' adjustment(s) recorded for '.$scopeLabel.'. Stock levels updated.')
                    ->success()
                    ->send();
            } else {
                Notification::make()
                    ->title('No differences to post')
                    ->body('Enter physical counts that differ from system stock.')
                    ->info()
                    ->send();
            }
        } catch (\Throwable $e) {
            logger()->info('Stock count notification skipped: '.$e->getMessage());
        }
    }
}
