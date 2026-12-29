<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\HasPermissionAccess;
use App\Filament\Resources\OrderResource\Pages;
use App\Models\Lot;
use App\Models\Order;
use App\Support\CodeGenerator;
use App\Support\StoreScope;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class OrderResource extends Resource
{
    use HasPermissionAccess;

    protected static ?string $model = Order::class;

    protected static ?string $permissionKey = 'orders';

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    protected static ?string $navigationGroup = 'Sales';

    protected static ?int $navigationSort = 1;

    public static function getEloquentQuery(): Builder
    {
        return StoreScope::apply(parent::getEloquentQuery());
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('order_number')
                ->default(fn () => CodeGenerator::make('ORD', Order::class, 'order_number'))
                ->required()
                ->maxLength(32)
                ->unique(ignoreRecord: true),
            Forms\Components\Select::make('store_id')
                ->relationship('store', 'name')
                ->searchable()
                ->preload()
                ->default(fn () => auth()->user()?->store_id)
                ->required(fn () => ! StoreScope::isLocked())
                ->visible(fn () => ! StoreScope::isLocked()),
            Forms\Components\Select::make('customer_id')
                ->relationship('customer', 'name')
                ->searchable()
                ->preload()
                ->nullable(),
            Forms\Components\Select::make('type')
                ->options(['business' => 'Business', 'retail' => 'Retail'])
                ->default('business')
                ->required(),
            Forms\Components\Select::make('status')
                ->options(Order::STATUSES)
                ->default('draft')
                ->required(),
            Forms\Components\DateTimePicker::make('ordered_at')->default(now()),
            Forms\Components\TextInput::make('invoice_number')->maxLength(64)->disabled(),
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
                                        $set('unit_price', $product->default_price ?? 0);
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
                            Forms\Components\TextInput::make('unit_price')
                                ->numeric()
                                ->inputMode('decimal')
                                ->default(0),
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
                Tables\Columns\TextColumn::make('order_number')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('store.name')->searchable(),
                Tables\Columns\TextColumn::make('customer.name')->searchable()->toggleable(),
                Tables\Columns\TextColumn::make('type')->badge()->toggleable(),
                Tables\Columns\TextColumn::make('items_count')->counts('items')->label('Items')->alignEnd(),
                Tables\Columns\TextColumn::make('total')->money(config('app.currency', 'INR'))->sortable()->alignEnd(),
                    Tables\Columns\TextColumn::make('status')->badge()->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray',
                        'confirmed' => 'gray',
                        'invoiced' => 'gray',
                        'paid' => 'success',
                        'delivered' => 'success',
                        'cancelled' => 'gray',
                        default => 'gray',
                    }),
            ])
            ->actions([
                Tables\Actions\Action::make('confirm')
                    ->label('Confirm')
                    ->icon('heroicon-m-check')
                    ->tooltip('Confirm this order: deducts the ordered quantities from the shop\'s stock and sets the status to Confirmed.')
                    ->visible(fn (Order $record) => $record->status === 'draft')
                    ->requiresConfirmation()
                    ->action(fn (Order $record) => $record->confirm()),
                Tables\Actions\Action::make('invoice')
                    ->label('Invoice')
                    ->icon('heroicon-m-document-text')
                    ->tooltip('Generate the invoice number/date and set the order status to Invoiced. No stock change.')
                    ->visible(fn (Order $record) => in_array($record->status, ['confirmed', 'invoiced']))
                    ->action(function (Order $record) {
                        $record->update([
                            'status' => 'invoiced',
                            'invoice_number' => $record->invoice_number ?? 'INV-'.$record->order_number,
                            'invoiced_at' => $record->invoiced_at ?? now(),
                        ]);
                    }),
                Tables\Actions\Action::make('paid')
                    ->label('Mark paid')
                    ->icon('heroicon-m-banknotes')
                    ->tooltip('Record that the invoice has been paid (sets status to Paid and the paid date). No stock change.')
                    ->visible(fn (Order $record) => $record->status === 'invoiced')
                    ->action(fn (Order $record) => $record->update(['status' => 'paid', 'paid_at' => now()])),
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
        return ['order_number'];
    }

    public static function getGlobalSearchResultTitle(\Illuminate\Database\Eloquent\Model $record): string
    {
        return 'Order '.$record->order_number;
    }

    public static function getGlobalSearchResultDetails(\Illuminate\Database\Eloquent\Model $record): array
    {
        return [
            'Shop' => $record->store?->name ?? '—',
            'Customer' => $record->customer?->name ?? '—',
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
