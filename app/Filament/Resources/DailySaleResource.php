<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\HasPermissionAccess;
use App\Filament\Resources\DailySaleResource\Pages;
use App\Models\DailySale;
use App\Services\InventoryService;
use App\Support\StoreScope;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DailySaleResource extends Resource
{
    use HasPermissionAccess;

    protected static ?string $model = DailySale::class;

    protected static ?string $permissionKey = 'daily_sales';

    protected static ?string $navigationIcon = 'heroicon-o-receipt-percent';

    protected static ?string $navigationGroup = 'Sales';

    protected static ?int $navigationSort = 2;

    public static function getEloquentQuery(): Builder
    {
        return StoreScope::apply(parent::getEloquentQuery());
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Sale details')
                ->description('Shop, product and pricing — the total updates as you type.')
                ->icon('heroicon-o-shopping-cart')
                ->iconColor('primary')
                ->columns(['default' => 1, 'sm' => 2])
                ->schema([
                    Forms\Components\Select::make('store_id')
                        ->relationship('store', 'name')
                        ->searchable()
                        ->preload()
                        ->live()
                        ->default(fn () => auth()->user()?->store_id)
                        ->required(fn () => ! StoreScope::isLocked())
                        ->visible(fn () => ! StoreScope::isLocked()),
                    Forms\Components\DatePicker::make('sale_date')
                        ->default(now())
                        ->required(),
                    Forms\Components\Select::make('product_id')
                        ->relationship('product', 'name')
                        ->searchable()
                        ->preload()
                        ->live()
                        ->required()
                        ->helperText(function (Forms\Get $get) {
                            $productId = $get('product_id');

                            if (! $productId) {
                                return 'Pick a product to see which stock to sell first (oldest expiry).';
                            }

                            $storeId = StoreScope::lockedStoreId();

                            if (! $storeId) {
                                $storeId = $get('store_id') ? (int) $get('store_id') : null;

                                if (! $storeId) {
                                    return 'Select a shop to see which stock to sell first (FEFO).';
                                }
                            }

                            return InventoryService::fefoHint($storeId, (int) $productId) ?? 'No remaining stock with a known expiry at this location.';
                        })
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('quantity_kg')
                        ->label('Quantity sold (kg)')
                        ->numeric()
                        ->inputMode('decimal')
                        ->step('0.001')
                        ->live(debounce: 300)
                        ->required(),
                    Forms\Components\TextInput::make('rate_per_kg')
                        ->label('Rate (₹ per kg)')
                        ->numeric()
                        ->inputMode('decimal')
                        ->step('0.01')
                        ->live(debounce: 300)
                        ->helperText('Quantity × rate — updates the total below.')
                        ->required(),
                    Forms\Components\Placeholder::make('calculated_total')
                        ->hiddenLabel()
                        ->content(fn (Forms\Get $get) => view('filament.forms.daily-sale-total', [
                            'quantity' => $get('quantity_kg'),
                            'rate' => $get('rate_per_kg'),
                        ]))
                        ->columnSpanFull(),
                    Forms\Components\Placeholder::make('expiry_prompt')
                        ->label('')
                        ->content(function (Forms\Get $get) {
                            $prompt = self::expiryPrompt($get);

                            return $prompt ? view('filament.forms.expiry-prompt', ['prompt' => $prompt]) : '';
                        })
                        ->visible(fn (Forms\Get $get) => self::expiryPrompt($get) !== null)
                        ->columnSpanFull(),
                    Forms\Components\Actions::make([
                        Forms\Components\Actions\Action::make('applyExpiryDiscount')
                            ->label('Apply expiry discount')
                            ->icon('heroicon-m-tag')
                            ->visible(fn (Forms\Get $get) => self::expiryPrompt($get) !== null)
                            ->action(function (Forms\Get $get, Forms\Set $set) {
                                $prompt = self::expiryPrompt($get);

                                if (! $prompt) {
                                    return;
                                }

                                $set('rate_per_kg', $prompt['suggested_rate']);

                                \Filament\Notifications\Notification::make()
                                    ->title('Expiry discount applied')
                                    ->body($prompt['discount_pct'].'% off → ₹'.number_format($prompt['suggested_rate'], 2).'/kg for '.$prompt['batch'].' (expires '.$prompt['expiry_label'].').')
                                    ->success()
                                    ->send();
                            }),
                    ])
                        ->visible(fn (Forms\Get $get) => self::expiryPrompt($get) !== null)
                        ->fullWidth(),
                ]),
            Forms\Components\Section::make('Payment & customer')
                ->description('How the sale was settled and who bought it.')
                ->icon('heroicon-o-banknotes')
                ->iconColor('primary')
                ->columns(['default' => 1, 'sm' => 2])
                ->schema([
                    Forms\Components\Select::make('payment_mode')
                        ->options(['cash' => 'Cash', 'upi' => 'UPI', 'card' => 'Card', 'credit' => 'Credit'])
                        ->default('cash'),
                    Forms\Components\TextInput::make('customer_name')
                        ->maxLength(255)
                        ->placeholder('Walk-in customer (optional)'),
                    Forms\Components\Textarea::make('notes')
                        ->rows(3)
                        ->columnSpanFull(),
                ]),
        ]);
    }

    protected static function expiryPrompt(Forms\Get $get): ?array
    {
        $productId = $get('product_id');

        if (! $productId) {
            return null;
        }

        $storeId = StoreScope::lockedStoreId() ?? ($get('store_id') ? (int) $get('store_id') : null);

        if (! $storeId) {
            return null;
        }

        return InventoryService::expiryDiscount($storeId, (int) $productId);
    }

    public static function table(Table $table): Table
    {
        $columns = [
            Tables\Columns\TextColumn::make('sale_date')->date()->sortable(),
        ];

        if (! StoreScope::isLocked()) {
            $columns[] = Tables\Columns\TextColumn::make('store.name')->searchable()->sortable();
        }

        $columns[] = Tables\Columns\TextColumn::make('product.name')->searchable()->sortable();
        $columns[] = Tables\Columns\TextColumn::make('fefo_batch')
            ->label('Batch / expiry (FEFO)')
            ->state(function (DailySale $record) {
                $allocation = InventoryService::allocationForSale($record);

                if (! $allocation) {
                    return '—';
                }

                $expiry = $allocation['expiry'] ? \Carbon\Carbon::parse($allocation['expiry'])->format('d M Y') : 'no expiry';

                return $allocation['label'].' · '.$expiry;
            })
            ->badge()
            ->color('gray')
            ->toggleable();
        $columns[] = Tables\Columns\TextColumn::make('quantity_kg')->label('Qty (kg)')->numeric(3)->sortable()->alignEnd();
        $columns[] = Tables\Columns\TextColumn::make('rate_per_kg')->label('Rate (₹/kg)')->money(config('app.currency', 'INR'))->sortable()->alignEnd();
        $columns[] = Tables\Columns\TextColumn::make('amount')->label('Amount')->money(config('app.currency', 'INR'))->sortable()->alignEnd();
        $columns[] = Tables\Columns\TextColumn::make('payment_mode')->badge()->toggleable();
        $columns[] = Tables\Columns\TextColumn::make('creator.name')->label('Recorded by')->toggleable();

        $filters = [];

        if (! StoreScope::isLocked()) {
            $filters[] = Tables\Filters\SelectFilter::make('store_id')->relationship('store', 'name');
        }

        $filters[] = Tables\Filters\Filter::make('sale_date')
            ->form([
                Forms\Components\DatePicker::make('from'),
                Forms\Components\DatePicker::make('until'),
            ])
            ->query(function (Builder $query, array $data): Builder {
                return $query
                    ->when($data['from'] ?? null, fn (Builder $q, $date) => $q->whereDate('sale_date', '>=', $date))
                    ->when($data['until'] ?? null, fn (Builder $q, $date) => $q->whereDate('sale_date', '<=', $date));
            });

        return $table
            ->columns($columns)
            ->defaultSort('sale_date', 'desc')
            ->filters($filters)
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
            'index' => Pages\ListDailySales::route('/'),
            'create' => Pages\CreateDailySale::route('/create'),
            'edit' => Pages\EditDailySale::route('/{record}/edit'),
        ];
    }
}
