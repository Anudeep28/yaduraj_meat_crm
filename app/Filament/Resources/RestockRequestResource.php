<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\HasPermissionAccess;
use App\Filament\Resources\RestockRequestResource\Pages;
use App\Models\Distribution;
use App\Models\RestockRequest;
use App\Support\CodeGenerator;
use App\Support\StoreScope;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class RestockRequestResource extends Resource
{
    use HasPermissionAccess;

    protected static ?string $model = RestockRequest::class;

    protected static ?string $permissionKey = 'restock_requests';

    protected static ?string $navigationIcon = 'heroicon-o-arrow-path-rounded-square';

    protected static ?string $navigationGroup = 'Inventory';

    protected static ?int $navigationSort = 4;

    protected static function viewRoles(): array
    {
        return ['admin', 'plant-manager', 'shop-manager'];
    }

    public static function getEloquentQuery(): Builder
    {
        return StoreScope::apply(parent::getEloquentQuery());
    }

    public static function getNavigationBadge(): ?string
    {
        $count = StoreScope::apply(RestockRequest::query())
            ->whereIn('status', ['requested', 'in_progress'])
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Pending restock requests (requested or awaiting delivery).';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Request details')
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
                    Forms\Components\TextInput::make('quantity_kg')
                        ->label('Quantity requested (kg)')
                        ->numeric()
                        ->inputMode('decimal')
                        ->step('0.001')
                        ->required(),
                    Forms\Components\Textarea::make('notes')->columnSpanFull(),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        $columns = [
            Tables\Columns\TextColumn::make('requested_at')->dateTime()->sortable(),
        ];

        if (! StoreScope::isLocked()) {
            $columns[] = Tables\Columns\TextColumn::make('store.name')->searchable();
        }

        $columns[] = Tables\Columns\TextColumn::make('product.name')->searchable();
        $columns[] = Tables\Columns\TextColumn::make('quantity_kg')->label('Qty (kg)')->numeric(3)->alignEnd();
        $columns[] = Tables\Columns\TextColumn::make('status')
            ->badge()
            ->formatStateUsing(fn ($state) => RestockRequest::STATUSES[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        'requested' => 'warning',
                        'in_progress' => 'info',
                        'received' => 'success',
                        'cancelled' => 'gray',
                        default => 'gray',
                    });
        $columns[] = Tables\Columns\TextColumn::make('distribution.code')->label('Distribution')->placeholder('—');
        $columns[] = Tables\Columns\TextColumn::make('requester.name')->label('Requested by')->toggleable();

        return $table
            ->columns($columns)
            ->defaultSort('requested_at', 'desc')
            ->actions([
                Tables\Actions\Action::make('createDistribution')
                    ->label('Create distribution')
                    ->tooltip('Creates a draft Plant → shop Distribution for this request and links it. Then press Deliver on that distribution — the request becomes Received and stock moves into the shop.')
                    ->icon('heroicon-m-truck')
                    ->visible(fn (RestockRequest $record) => $record->status === 'requested'
                        && (auth()->user()?->hasAnyRole(['admin', 'plant-manager']) ?? false))
                    ->requiresConfirmation()
                    ->action(function (RestockRequest $record) {
                        DB::transaction(function () use ($record) {
                            $distribution = Distribution::create([
                                'code' => CodeGenerator::make('DST', Distribution::class),
                                'from_store_id' => null,
                                'to_store_id' => $record->store_id,
                                'status' => 'drafted',
                                'notes' => 'Restock request #'.$record->id,
                            ]);

                            $distribution->items()->create([
                                'product_id' => $record->product_id,
                                'quantity' => $record->quantity_kg,
                                'unit' => 'kg',
                            ]);

                            $record->update([
                                'status' => 'in_progress',
                                'handled_by' => auth()->id(),
                                'handled_at' => now(),
                                'distribution_id' => $distribution->id,
                            ]);
                        });

                        Notification::make()
                            ->title('Distribution created')
                            ->body('Open it under Livestock → Distributions and mark it delivered to move stock.')
                            ->success()
                            ->send();
                    }),
                Tables\Actions\Action::make('cancel')
                    ->label('Cancel')
                    ->tooltip('Cancel this restock request. It will not be delivered. No stock is changed.')
                    ->icon('heroicon-m-x-mark')
                    ->color('danger')
                    ->visible(fn (RestockRequest $record) => in_array($record->status, ['requested', 'in_progress'], true))
                    ->requiresConfirmation()
                    ->action(fn (RestockRequest $record) => $record->update([
                        'status' => 'cancelled',
                        'handled_by' => auth()->id(),
                        'handled_at' => now(),
                    ])),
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
            'index' => Pages\ListRestockRequests::route('/'),
            'create' => Pages\CreateRestockRequest::route('/create'),
            'edit' => Pages\EditRestockRequest::route('/{record}/edit'),
        ];
    }
}
