<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\HasPermissionAccess;
use App\Filament\Resources\StockMovementResource\Pages;
use App\Models\StockMovement;
use App\Support\StoreScope;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class StockMovementResource extends Resource
{
    use HasPermissionAccess;

    protected static ?string $permissionKey = null;

    protected static ?string $model = StockMovement::class;

    public static function getEloquentQuery(): Builder
    {
        return StoreScope::apply(parent::getEloquentQuery());
    }

    protected static ?string $navigationIcon = 'heroicon-o-arrows-right-left';

    protected static ?string $navigationGroup = 'Inventory';

    protected static ?int $navigationSort = 2;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('occurred_at')->dateTime()->sortable(),
                Tables\Columns\TextColumn::make('store.name')->placeholder('Plant / Warehouse'),
                Tables\Columns\TextColumn::make('product.name')->searchable(),
                Tables\Columns\TextColumn::make('type')->badge()->color(fn (string $state): string => match ($state) {
                    'in' => 'success',
                    'out' => 'danger',
                    'adjust' => 'warning',
                    default => 'gray',
                }),
                Tables\Columns\TextColumn::make('quantity')->numeric(3)->sortable()->alignEnd(),
                Tables\Columns\TextColumn::make('unit'),
                Tables\Columns\TextColumn::make('expiry_date')->date()->label('Expiry')->sortable()->toggleable(),
                Tables\Columns\TextColumn::make('lot.code')->placeholder('—')->label('Animal lot'),
                Tables\Columns\TextColumn::make('manufacturingBatch.code')->placeholder('—')->label('Mfg batch'),
                Tables\Columns\TextColumn::make('creator.name')->label('By')->toggleable(),
            ])
            ->defaultSort('occurred_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('type')->options(['in' => 'In', 'out' => 'Out', 'adjust' => 'Adjust']),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStockMovements::route('/'),
        ];
    }
}
