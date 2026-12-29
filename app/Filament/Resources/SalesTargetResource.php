<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\HasPermissionAccess;
use App\Filament\Resources\SalesTargetResource\Pages;
use App\Models\SalesTarget;
use App\Support\StoreScope;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SalesTargetResource extends Resource
{
    use HasPermissionAccess;

    protected static ?string $model = SalesTarget::class;

    protected static ?string $permissionKey = 'sales_targets';

    protected static ?string $navigationIcon = 'heroicon-o-flag';

    protected static ?string $navigationGroup = 'Sales';

    protected static ?string $navigationLabel = 'Sales Targets';

    protected static ?string $modelLabel = 'sales target';

    protected static ?int $navigationSort = 4;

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
            Forms\Components\Section::make('Target details')
                ->schema([
                    Forms\Components\Select::make('store_id')
                        ->relationship('store', 'name')
                        ->searchable()
                        ->preload()
                        ->default(fn () => auth()->user()?->store_id)
                        ->required(fn () => ! StoreScope::isLocked())
                        ->visible(fn () => ! StoreScope::isLocked()),
                    Forms\Components\Select::make('month')
                        ->options(fn () => collect(range(-6, 6))->mapWithKeys(function ($offset) {
                            $date = now()->startOfMonth()->addMonths($offset);

                            return [$date->toDateString() => $date->format('F Y')];
                        })->all())
                        ->default(now()->startOfMonth()->toDateString())
                        ->required(),
                    Forms\Components\TextInput::make('target_amount')
                        ->label('Monthly target (₹)')
                        ->numeric()
                        ->inputMode('decimal')
                        ->step('0.01')
                        ->required(),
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

        $columns[] = Tables\Columns\TextColumn::make('month')->date('F Y')->sortable();
        $columns[] = Tables\Columns\TextColumn::make('target_amount')
            ->label('Target (₹)')
            ->formatStateUsing(fn ($state) => '₹'.number_format((float) $state, 2))
            ->sortable()
            ->alignEnd();

        return $table
            ->columns($columns)
            ->defaultSort('month', 'desc')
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
            'index' => Pages\ListSalesTargets::route('/'),
            'create' => Pages\CreateSalesTarget::route('/create'),
            'edit' => Pages\EditSalesTarget::route('/{record}/edit'),
        ];
    }
}
