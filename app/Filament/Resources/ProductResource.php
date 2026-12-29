<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\HasPermissionAccess;
use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    use HasPermissionAccess;

    protected static ?string $model = Product::class;

    protected static ?string $permissionKey = 'products';

    protected static function viewRoles(): array
    {
        return ['admin', 'plant-manager'];
    }

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    protected static ?string $navigationGroup = 'Master Data';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Details')
                ->schema([
                    Forms\Components\TextInput::make('name')->required()->maxLength(255),
                    Forms\Components\TextInput::make('sku')
                        ->label('SKU')
                        ->required()
                        ->maxLength(64)
                        ->unique(ignoreRecord: true),
                    Forms\Components\Select::make('category')
                        ->options([
                            'primal' => 'Primal Cut',
                            'mince' => 'Minced',
                            'burger' => 'Burger',
                            'sausage' => 'Sausage',
                            'kofta' => 'Kofta',
                            'other' => 'Other',
                        ]),
                    Forms\Components\Select::make('unit')
                        ->options(['kg' => 'Kilogram', 'piece' => 'Piece', 'pack' => 'Pack'])
                        ->default('kg')
                        ->required(),
                ])
                ->columns(2),
            Forms\Components\Section::make('Pricing & stock')
                ->schema([
                    Forms\Components\TextInput::make('default_price')
                        ->numeric()
                        ->prefix(config('app.currency_symbol', '₹'))
                        ->inputMode('decimal'),
                    Forms\Components\TextInput::make('reorder_level')
                        ->label('Reorder level (min stock)')
                        ->numeric()
                        ->inputMode('decimal')
                        ->default(0)
                        ->helperText('When a shop’s stock falls below this, it is flagged for restock.'),
                    Forms\Components\TextInput::make('shelf_life_days')
                        ->label('Shelf life (days)')
                        ->numeric()
                        ->step(1)
                        ->minValue(0)
                        ->helperText('Used to auto-calculate expiry dates for new manufacturing batches.'),
                    Forms\Components\Toggle::make('is_active')->default(true),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sku')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('category')->badge()->toggleable(),
                Tables\Columns\TextColumn::make('unit')->toggleable(),
                Tables\Columns\TextColumn::make('default_price')->money(config('app.currency', 'INR'))->sortable()->alignEnd(),
                Tables\Columns\TextColumn::make('reorder_level')->label('Reorder level')->numeric(3)->toggleable()->alignEnd(),
                Tables\Columns\TextColumn::make('shelf_life_days')->label('Shelf life (days)')->toggleable()->alignEnd(),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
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

    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'sku'];
    }

    public static function getGlobalSearchResultTitle(\Illuminate\Database\Eloquent\Model $record): string
    {
        return $record->sku.' — '.$record->name;
    }

    public static function getGlobalSearchResultDetails(\Illuminate\Database\Eloquent\Model $record): array
    {
        return [
            'Category' => $record->category ?? '—',
            'Unit' => $record->unit ?? '—',
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
