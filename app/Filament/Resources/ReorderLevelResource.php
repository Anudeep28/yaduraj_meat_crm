<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\HasPermissionAccess;
use App\Filament\Resources\ReorderLevelResource\Pages;
use App\Models\StoreReorderLevel;
use App\Support\StoreScope;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ReorderLevelResource extends Resource
{
    use HasPermissionAccess;

    protected static ?string $model = StoreReorderLevel::class;

    protected static ?string $permissionKey = 'reorder_levels';

    protected static ?string $navigationIcon = 'heroicon-o-adjustments-vertical';

    protected static ?string $navigationGroup = 'Inventory';

    protected static ?string $navigationLabel = 'Reorder Levels';

    protected static ?string $modelLabel = 'shop reorder level';

    protected static ?string $pluralModelLabel = 'shop reorder levels';

    protected static ?int $navigationSort = 5;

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
            Forms\Components\Section::make('Reorder level')
                ->schema([
                    Forms\Components\Select::make('store_id')
                        ->relationship('store', 'name')
                        ->searchable()
                        ->preload()
                        ->default(fn () => auth()->user()?->store_id)
                        ->required(fn () => ! StoreScope::isLocked())
                        ->visible(fn () => ! StoreScope::isLocked()),
                    Forms\Components\Select::make('product_id')
                        ->relationship('product', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),
                    Forms\Components\TextInput::make('reorder_level')
                        ->label('Reorder level (kg)')
                        ->numeric()
                        ->inputMode('decimal')
                        ->step('0.001')
                        ->required()
                        ->helperText('Stock below this level is flagged Low for this shop. This overrides the product-level reorder level.'),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        $columns = [];

        if (! StoreScope::isLocked()) {
            $columns[] = Tables\Columns\TextColumn::make('store.name')->searchable()->sortable();
        }

        $columns[] = Tables\Columns\TextColumn::make('product.name')->searchable()->sortable();
        $columns[] = Tables\Columns\TextColumn::make('reorder_level')->label('Reorder level (kg)')->numeric(3)->alignEnd();
        $columns[] = Tables\Columns\TextColumn::make('updated_at')->dateTime()->toggleable(isToggledHiddenByDefault: true);

        return $table
            ->columns($columns)
            ->defaultSort('store_id')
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
            'index' => Pages\ListReorderLevels::route('/'),
            'create' => Pages\CreateReorderLevel::route('/create'),
            'edit' => Pages\EditReorderLevel::route('/{record}/edit'),
        ];
    }
}
