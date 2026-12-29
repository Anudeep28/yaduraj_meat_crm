<?php

namespace App\Filament\Pages;

use App\Models\Product;
use App\Models\Store;
use App\Services\InventoryService;
use App\Support\StoreScope;
use Filament\Pages\Page;

class StockPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'Inventory';

    protected static ?string $navigationLabel = 'Stock Levels';

    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.pages.stock';

    public function getTitle(): string
    {
        return 'Stock Levels';
    }

    public array $rows = [];

    public array $summary = ['ok' => 0, 'low' => 0, 'out' => 0];

    public float $stockValue = 0.0;

    public float $restockValue = 0.0;

    public int $expiringCount = 0;

    public array $shopOptions = [];

    public string $selectedShop = 'all';

    public bool $onlyLow = false;

    public bool $locked = false;

    public string $scopeLabel = '';

    public function mount(): void
    {
        $this->locked = StoreScope::isLocked();
        $this->shopOptions = $this->locked ? [] : Store::shops()->orderBy('name')->pluck('name', 'id')->all();

        $onlyLow = request()->query('only_low');
        $this->onlyLow = $onlyLow === '1' || $onlyLow === 'true';

        if ($this->locked) {
            $scope = (string) StoreScope::lockedStoreId();
            $this->selectedShop = $scope;
            $this->scopeLabel = Store::find(StoreScope::lockedStoreId())?->name ?? 'My shop';
        } else {
            $shop = (string) (request()->query('shop') ?: 'all');

            if (! in_array($shop, ['all', 'plant'], true) && ! array_key_exists((int) $shop, $this->shopOptions)) {
                $shop = 'all';
            }

            $this->selectedShop = $shop;
            $this->scopeLabel = match (true) {
                $shop === 'all' => 'All shops',
                $shop === 'plant' => 'Plant / Warehouse',
                default => $this->shopOptions[(int) $shop] ?? 'Shop',
            };
            $scope = $shop;
        }

        $allRows = InventoryService::stockRows($scope, false);

        $summary = ['ok' => 0, 'low' => 0, 'out' => 0];
        foreach ($allRows as $row) {
            $summary[$row['status']]++;
        }
        $this->summary = $summary;

        $this->rows = $this->onlyLow
            ? array_values(array_filter($allRows, fn ($row) => in_array($row['status'], ['low', 'out'], true)))
            : $allRows;

        // Inventory valuation at list price.
        $prices = Product::pluck('default_price', 'id');
        $stockValue = 0.0;
        $restockValue = 0.0;

        foreach ($this->rows as $row) {
            $price = (float) ($prices[$row['product_id']] ?? 0);
            $stockValue += $row['balance'] * $price;
            $restockValue += $row['restock_qty'] * $price;
        }

        $this->stockValue = round($stockValue, 2);
        $this->restockValue = round($restockValue, 2);

        $this->expiringCount = count(array_filter(
            $this->rows,
            fn ($row) => ($row['days_to_expiry'] ?? null) !== null && $row['days_to_expiry'] <= 7
        ));
    }
}
