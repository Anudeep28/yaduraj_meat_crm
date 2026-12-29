<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\HasPermissionAccess;
use App\Filament\Resources\StoreResource\Pages;
use App\Models\Store;
use App\Support\CodeGenerator;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class StoreResource extends Resource
{
    use HasPermissionAccess;

    protected static ?string $model = Store::class;

    protected static ?string $permissionKey = 'stores';

    protected static function viewRoles(): array
    {
        return ['admin', 'plant-manager', 'shop-manager'];
    }

    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';

    protected static ?string $navigationGroup = 'Master Data';

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if ($user && $user->store_id && ! $user->hasAnyRole(['admin', 'plant-manager'])) {
            $query->whereKey($user->store_id);
        }

        return $query;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Details')
                ->schema([
                    Forms\Components\TextInput::make('name')->required()->maxLength(255),
                    Forms\Components\TextInput::make('code')
                        ->default(fn () => CodeGenerator::make('STO', Store::class))
                        ->required()
                        ->maxLength(32)
                        ->unique(ignoreRecord: true),
                    Forms\Components\TextInput::make('manager_name')->maxLength(255),
                    Forms\Components\TextInput::make('phone')->tel()->maxLength(64),
                ])
                ->columns(2),
            Forms\Components\Section::make('Location & status')
                ->schema([
                    Forms\Components\Textarea::make('address')->columnSpanFull(),
                    Forms\Components\Toggle::make('is_active')->default(true),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('manager_name')->toggleable(),
                Tables\Columns\TextColumn::make('phone')->toggleable(),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
                Tables\Columns\TextColumn::make('orders_count')->counts('orders')->label('Orders')->alignEnd(),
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
        return ['name', 'code'];
    }

    public static function getGlobalSearchResultTitle(\Illuminate\Database\Eloquent\Model $record): string
    {
        return $record->name;
    }

    public static function getGlobalSearchResultDetails(\Illuminate\Database\Eloquent\Model $record): array
    {
        return [
            'Code' => $record->code ?? '—',
            'Phone' => $record->phone ?? '—',
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStores::route('/'),
            'create' => Pages\CreateStore::route('/create'),
            'edit' => Pages\EditStore::route('/{record}/edit'),
        ];
    }
}
