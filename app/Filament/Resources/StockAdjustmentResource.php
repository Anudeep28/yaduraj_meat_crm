<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\HasPermissionAccess;
use App\Filament\Resources\StockAdjustmentResource\Pages;
use App\Models\StockAdjustment;
use App\Support\StoreScope;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class StockAdjustmentResource extends Resource
{
    use HasPermissionAccess;

    protected static ?string $model = StockAdjustment::class;

    protected static ?string $permissionKey = 'stock_adjustments';

    protected static ?string $navigationIcon = 'heroicon-o-adjustments-horizontal';

    protected static ?string $navigationGroup = 'Inventory';

    protected static ?int $navigationSort = 3;

    protected static function viewRoles(): array
    {
        return ['admin', 'plant-manager', 'shop-manager'];
    }

    public static function getEloquentQuery(): Builder
    {
        return StoreScope::apply(parent::getEloquentQuery());
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Item & location')
                ->schema([
                    Forms\Components\Select::make('store_id')
                        ->relationship('store', 'name')
                        ->searchable()
                        ->preload()
                        ->placeholder('Plant / Warehouse')
                        ->default(fn () => auth()->user()?->store_id)
                        ->required(fn () => ! StoreScope::isLocked())
                        ->visible(fn () => ! StoreScope::isLocked())
                        ->helperText('Leave empty for the plant / warehouse.'),
                    Forms\Components\Select::make('product_id')
                        ->relationship('product', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),
                ])
                ->columns(2),
            Forms\Components\Section::make('Adjustment details')
                ->schema([
                    Forms\Components\Select::make('type')
                        ->options(StockAdjustment::TYPES)
                        ->default('wastage')
                        ->required()
                        ->helperText('Wastage, spoilage, damage and count decreases reduce stock; count increase and return add stock.'),
                    Forms\Components\TextInput::make('quantity_kg')
                        ->label('Quantity (kg)')
                        ->numeric()
                        ->inputMode('decimal')
                        ->step('0.001')
                        ->required(),
                    Forms\Components\DateTimePicker::make('adjusted_at')->default(now()),
                    Forms\Components\Textarea::make('notes')->columnSpanFull(),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        $columns = [
            Tables\Columns\TextColumn::make('adjusted_at')->dateTime()->sortable(),
        ];

        if (! StoreScope::isLocked()) {
            $columns[] = Tables\Columns\TextColumn::make('store.name')->placeholder('Plant / Warehouse');
        }

        $columns[] = Tables\Columns\TextColumn::make('product.name')->searchable();
        $columns[] = Tables\Columns\TextColumn::make('type')
            ->badge()
            ->formatStateUsing(fn ($state) => StockAdjustment::TYPES[$state] ?? $state)
            ->color(fn (string $state): string => match ($state) {
                'wastage', 'spoilage', 'damage' => 'danger',
                'count_decrease' => 'warning',
                'count_increase', 'return' => 'success',
                default => 'gray',
            });
        $columns[] = Tables\Columns\TextColumn::make('quantity_kg')->label('Qty (kg)')->numeric(3)->alignEnd();
        $columns[] = Tables\Columns\TextColumn::make('creator.name')->label('By')->toggleable();
        $columns[] = Tables\Columns\TextColumn::make('notes')->limit(40)->toggleable();

        return $table
            ->columns($columns)
            ->defaultSort('adjusted_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('type')->options(StockAdjustment::TYPES),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListStockAdjustments::route('/'),
            'create' => Pages\CreateStockAdjustment::route('/create'),
            'edit' => Pages\EditStockAdjustment::route('/{record}/edit'),
        ];
    }
}
