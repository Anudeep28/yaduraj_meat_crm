<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\HasPermissionAccess;
use App\Filament\Pages\LabelPage;
use App\Filament\Pages\TracePage;
use App\Filament\Resources\LotResource\Pages;
use App\Models\Lot;
use App\Support\CodeGenerator;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LotResource extends Resource
{
    use HasPermissionAccess;

    protected static ?string $model = Lot::class;

    protected static ?string $permissionKey = 'lots';

    protected static function viewRoles(): array
    {
        return ['admin', 'plant-manager'];
    }

    protected static ?string $navigationIcon = 'heroicon-o-archive-box';

    protected static ?string $navigationGroup = 'Lifecycle';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('code')
                ->default(fn () => CodeGenerator::make('LOT', Lot::class))
                ->required()
                ->maxLength(32)
                ->unique(ignoreRecord: true),
            Forms\Components\Select::make('supplier_id')
                ->relationship('supplier', 'name')
                ->searchable()
                ->preload()
                ->required()
                ->createOptionForm([
                    Forms\Components\TextInput::make('name')->required(),
                    Forms\Components\TextInput::make('code')->required(),
                ]),
            Forms\Components\Select::make('species')
                ->options([
                    'beef' => 'Beef',
                    'chicken' => 'Chicken',
                    'lamb' => 'Lamb',
                    'goat' => 'Goat',
                    'pork' => 'Pork',
                    'other' => 'Other',
                ]),
            Forms\Components\TextInput::make('quantity_kg')
                ->label('Quantity (kg)')
                ->numeric()
                ->inputMode('decimal')
                ->required(),
            Forms\Components\DateTimePicker::make('received_at')->default(now()),
            Forms\Components\DatePicker::make('slaughter_date'),
            Forms\Components\DatePicker::make('expiry_date'),
            Forms\Components\Select::make('status')
                ->options(Lot::STATUSES)
                ->default('received')
                ->required(),
            Forms\Components\Textarea::make('notes')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('supplier.name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('species')->toggleable(),
                Tables\Columns\TextColumn::make('quantity_kg')->numeric(3)->sortable()->label('Qty (kg)'),
                Tables\Columns\TextColumn::make('received_at')->dateTime()->sortable()->toggleable(),
                Tables\Columns\TextColumn::make('expiry_date')->date()->sortable(),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn (string $state): string => match ($state) {
                    'received' => 'gray',
                    'in_cutting' => 'info',
                    'cut' => 'info',
                    'in_manufacturing' => 'warning',
                    'completed' => 'success',
                    'recalled' => 'danger',
                    default => 'gray',
                }),
            ])
            ->actions([
                Tables\Actions\Action::make('trace')
                    ->label('Trace')
                    ->icon('heroicon-m-magnifying-glass')
                    ->tooltip('Open the full trace for this lot: supplier, cutting, manufacturing, distribution and sales.')
                    ->url(fn (Lot $record) => TracePage::getUrl(['q' => $record->code])),
                Tables\Actions\Action::make('label')
                    ->label('Label')
                    ->icon('heroicon-m-qr-code')
                    ->tooltip('Open and print this lot\'s QR label (code, item and expiry date).')
                    ->url(fn (Lot $record) => LabelPage::getUrl(['code' => $record->code, 'type' => 'lot'])),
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
        return 'Lot '.$record->code;
    }

    public static function getGlobalSearchResultDetails(\Illuminate\Database\Eloquent\Model $record): array
    {
        return [
            'Species' => ucfirst((string) ($record->species ?? '—')),
            'Supplier' => $record->supplier?->name ?? '—',
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLots::route('/'),
            'create' => Pages\CreateLot::route('/create'),
            'edit' => Pages\EditLot::route('/{record}/edit'),
        ];
    }
}
