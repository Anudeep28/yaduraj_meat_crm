<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\HasPermissionAccess;
use App\Filament\Pages\LabelPage;
use App\Filament\Pages\TracePage;
use App\Filament\Resources\ManufacturingBatchResource\Pages;
use App\Models\ManufacturingBatch;
use App\Support\CodeGenerator;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ManufacturingBatchResource extends Resource
{
    use HasPermissionAccess;

    protected static ?string $model = ManufacturingBatch::class;

    protected static ?string $permissionKey = 'manufacturing_batches';

    protected static function viewRoles(): array
    {
        return ['admin', 'plant-manager'];
    }

    protected static ?string $navigationIcon = 'heroicon-o-fire';

    protected static ?string $navigationGroup = 'Livestock';

    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Batch details')
                ->schema([
                    Forms\Components\TextInput::make('code')
                        ->default(fn () => CodeGenerator::make('MFG', ManufacturingBatch::class))
                        ->required()
                        ->maxLength(32)
                        ->unique(ignoreRecord: true),
                    Forms\Components\Select::make('product_id')
                        ->relationship('product', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),
                    Forms\Components\TextInput::make('quantity')
                        ->numeric()
                        ->inputMode('decimal')
                        ->required(),
                    Forms\Components\Select::make('unit')
                        ->options(['kg' => 'Kilogram', 'piece' => 'Piece', 'pack' => 'Pack'])
                        ->default('kg')
                        ->required(),
                ])
                ->columns(2),
            Forms\Components\Section::make('Production')
                ->schema([
                    Forms\Components\Select::make('cutBatches')
                        ->relationship('cutBatches', 'code')
                        ->multiple()
                        ->preload()
                        ->label('Source cut batches')
                        ->columnSpanFull(),
                    Forms\Components\DateTimePicker::make('produced_at')->default(now()),
                    Forms\Components\DatePicker::make('expiry_date'),
                    Forms\Components\Textarea::make('notes')->columnSpanFull(),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('product.name')->searchable()->sortable()->label('Product'),
                Tables\Columns\TextColumn::make('quantity')->numeric(3)->sortable()->alignEnd(),
                Tables\Columns\TextColumn::make('unit')->toggleable(),
                Tables\Columns\TextColumn::make('produced_at')->dateTime()->sortable()->toggleable(),
                Tables\Columns\TextColumn::make('expiry_date')->date()->toggleable(),
                Tables\Columns\TextColumn::make('cutBatches_count')->counts('cutBatches')->label('Cuts')->alignEnd(),
            ])
            ->actions([
                Tables\Actions\Action::make('trace')
                    ->label('Trace')
                    ->icon('heroicon-m-magnifying-glass')
                    ->tooltip('Open the full trace for this manufacturing batch: source cut batches, animal lot, distribution and sales.')
                    ->url(fn (ManufacturingBatch $record) => TracePage::getUrl(['q' => $record->code])),
                Tables\Actions\Action::make('label')
                    ->label('Label')
                    ->icon('heroicon-m-qr-code')
                    ->tooltip('Open and print this batch\'s QR label (code, product and expiry date).')
                    ->url(fn (ManufacturingBatch $record) => LabelPage::getUrl(['code' => $record->code, 'type' => 'mfg'])),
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
        return 'Batch '.$record->code;
    }

    public static function getGlobalSearchResultDetails(\Illuminate\Database\Eloquent\Model $record): array
    {
        return [
            'Product' => $record->product?->name ?? '—',
            'Quantity' => trim(($record->quantity ?? '0').' '.($record->unit ?? '')),
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListManufacturingBatches::route('/'),
            'create' => Pages\CreateManufacturingBatch::route('/create'),
            'edit' => Pages\EditManufacturingBatch::route('/{record}/edit'),
        ];
    }
}
