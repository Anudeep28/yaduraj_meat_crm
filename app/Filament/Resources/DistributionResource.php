<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\HasPermissionAccess;
use App\Filament\Resources\DistributionResource\Pages;
use App\Models\Distribution;
use App\Models\Lot;
use App\Models\Store;
use App\Support\CodeGenerator;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DistributionResource extends Resource
{
    use HasPermissionAccess;

    protected static ?string $model = Distribution::class;

    protected static ?string $permissionKey = 'distributions';

    protected static function viewRoles(): array
    {
        return ['admin', 'plant-manager', 'shop-manager'];
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if ($user && $user->store_id && ! $user->hasAnyRole(['admin', 'plant-manager'])) {
            $query->where('to_store_id', $user->store_id);
        }

        return $query;
    }

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    protected static ?string $navigationGroup = 'Livestock';

    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('code')
                ->default(fn () => CodeGenerator::make('DST', Distribution::class))
                ->required()
                ->maxLength(32)
                ->unique(ignoreRecord: true),
            Forms\Components\Placeholder::make('from_plant')
                ->label('From (company plant)')
                ->content(fn (): string => Store::plantName().' — our own plant')
                ->helperText('Distributions always ship from the company\'s own processing plant.'),
            Forms\Components\Select::make('to_store_id')
                ->relationship('toStore', 'name', fn (Builder $query) => $query->where('code', '!=', 'PLANT'))
                ->label('To store')
                ->searchable()
                ->preload()
                ->required(),
            Forms\Components\TextInput::make('vehicle_number')->maxLength(64),
            Forms\Components\TextInput::make('driver_name')->maxLength(255),
            Forms\Components\TextInput::make('temperature_c')->numeric()->inputMode('decimal')->label('Temperature (°C)'),
            Forms\Components\DateTimePicker::make('dispatched_at'),
            Forms\Components\DateTimePicker::make('received_at'),
            Forms\Components\Select::make('status')
                ->options(Distribution::STATUSES)
                ->default('drafted')
                ->required(),
            Forms\Components\Textarea::make('notes')->columnSpanFull(),

            Forms\Components\Section::make('Items')
                ->schema([
                    Forms\Components\Repeater::make('items')
                        ->relationship()
                        ->schema([
                            Forms\Components\Select::make('product_id')
                                ->relationship('product', 'name')
                                ->required()
                                ->live()
                                ->afterStateUpdated(function ($state, Forms\Set $set) {
                                    $product = \App\Models\Product::find($state);
                                    if ($product) {
                                        $set('unit', $product->unit ?? 'kg');
                                    }
                                }),
                            Forms\Components\TextInput::make('quantity')
                                ->numeric()
                                ->inputMode('decimal')
                                ->required(),
                            Forms\Components\Select::make('unit')
                                ->options(['kg' => 'Kilogram', 'piece' => 'Piece', 'pack' => 'Pack'])
                                ->default('kg')
                                ->required(),
                            Forms\Components\Select::make('lot_id')
                                ->relationship('lot', 'code')
                                ->getOptionLabelFromRecordUsing(fn (Lot $record): string => $record->selectLabel())
                                ->searchable()
                                ->preload()
                                ->nullable()
                                ->label('Animal Lot')
                                ->placeholder('Optional — animal lot'),
                            Forms\Components\Select::make('cut_batch_id')
                                ->relationship('cutBatch', 'code')
                                ->searchable()
                                ->preload()
                                ->nullable()
                                ->label('Cut batch')
                                ->placeholder('Optional — cut batch'),
                            Forms\Components\Select::make('manufacturing_batch_id')
                                ->relationship('manufacturingBatch', 'code')
                                ->searchable()
                                ->preload()
                                ->nullable()
                                ->label('Manufacturing batch')
                                ->placeholder('Optional — mfg batch'),
                        ])
                        ->columns(3)
                        ->columnSpanFull()
                        ->addActionLabel('Add item'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('from_company')
                    ->label('From (company plant)')
                    ->getStateUsing(fn (): string => Store::plantName())
                    ->toggleable(),
                Tables\Columns\TextColumn::make('toStore.name')->searchable()->label('To store'),
                Tables\Columns\TextColumn::make('vehicle_number')->toggleable(),
                Tables\Columns\TextColumn::make('temperature_c')->label('Temp (°C)')->toggleable()->alignEnd(),
                Tables\Columns\TextColumn::make('items_count')->counts('items')->label('Items')->alignEnd(),
                Tables\Columns\TextColumn::make('status')
                    ->formatStateUsing(fn (?string $state): string => Distribution::STATUSES[$state] ?? ucfirst((string) $state))
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'drafted' => 'gray',
                        'dispatched' => 'info',
                        'in_transit' => 'warning',
                        'delivered' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->actions([
                Tables\Actions\Action::make('deliver')
                    ->label('Deliver')
                    ->icon('heroicon-m-check-circle')
                    ->tooltip('Mark as delivered: moves the quantities out of the source and into the shop (with batch expiry), and closes any linked restock request as Received.')
                    ->visible(fn (Distribution $record) => ! in_array($record->status, ['delivered', 'cancelled']))
                    ->requiresConfirmation()
                    ->action(fn (Distribution $record) => $record->deliver()),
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
        return ['code'];
    }

    public static function getGlobalSearchResultTitle(\Illuminate\Database\Eloquent\Model $record): string
    {
        return 'Distribution '.$record->code;
    }

    public static function getGlobalSearchResultDetails(\Illuminate\Database\Eloquent\Model $record): array
    {
        return [
            'Status' => ucfirst((string) ($record->status ?? '—')),
            'Vehicle' => $record->vehicle_number ?? '—',
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDistributions::route('/'),
            'create' => Pages\CreateDistribution::route('/create'),
            'edit' => Pages\EditDistribution::route('/{record}/edit'),
        ];
    }
}
