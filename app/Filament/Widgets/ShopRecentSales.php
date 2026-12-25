<?php

namespace App\Filament\Widgets;

use App\Models\DailySale;
use App\Models\Store;
use App\Support\StoreScope;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class ShopRecentSales extends BaseWidget
{
    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 3;

    public static function canView(): bool
    {
        return StoreScope::isLocked();
    }

    protected function getTableQuery(): Builder
    {
        $storeId = StoreScope::lockedStoreId();

        return DailySale::query()
            ->where('store_id', $storeId)
            ->orderByDesc('sale_date')
            ->orderByDesc('id');
    }

    public function table(Table $table): Table
    {
        $storeId = StoreScope::lockedStoreId();
        $shop = $storeId ? Store::find($storeId) : null;

        return $table
            ->query($this->getTableQuery())
            ->heading('Recent sales'.($shop ? ' — '.$shop->name : ''))
            ->description('Your latest recorded daily sales.')
            ->columns([
                TextColumn::make('sale_date')->date()->sortable(),
                TextColumn::make('product.name')->label('Product'),
                TextColumn::make('quantity_kg')->label('Qty (kg)')->numeric(3),
                TextColumn::make('rate_per_kg')->label('Rate (₹/kg)')->money(config('app.currency', 'INR')),
                TextColumn::make('amount')->label('Amount')->money(config('app.currency', 'INR')),
                TextColumn::make('payment_mode')->badge(),
            ])
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(5)
            ->emptyStateHeading('No sales recorded yet')
            ->emptyStateDescription('Use Sales → Daily Sales → New daily sale to record your first sale.');
    }
}
