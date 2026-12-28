<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\HasPermissionAccess;
use App\Filament\Pages\LabelPage;
use App\Filament\Pages\TracePage;
use App\Filament\Resources\CutBatchResource\Pages;
use App\Models\CutBatch;
use App\Models\Lot;
use App\Support\CodeGenerator;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CutBatchResource extends Resource
{
    use HasPermissionAccess;

    protected static ?string $model = CutBatch::class;

    protected static ?string $permissionKey = 'cut_batches';

    protected static function viewRoles(): array
    {
        return ['admin', 'plant-manager'];
    }

    protected static ?string $modelLabel = 'Cut Batch';

    protected static ?string $pluralModelLabel = 'Cut Batches';

    protected static ?string $navigationLabel = 'Cut Batches';

    protected static ?string $navigationIcon = 'heroicon-o-scissors';

    protected static ?string $navigationGroup = 'Livestock';

    protected static ?int $navigationSort = 4;

    /**
     * How many animals of a lot are still live (add back this record's own count
     * when editing, because it is already included in animalsCut()).
     */
    public static function availableAnimals($lotId, ?CutBatch $record = null): ?int
    {
        if (! $lotId) {
            return null;
        }

        $lot = Lot::find($lotId);

        if (! $lot) {
            return null;
        }

        $extra = ($record && (int) $record->lot_id === (int) $lotId) ? (int) $record->animals_cut : 0;

        return $lot->remainingAnimals() + $extra;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('code')
                ->default(fn () => CodeGenerator::make('CUT', CutBatch::class))
                ->required()
                ->maxLength(32)
                ->unique(ignoreRecord: true),
            Forms\Components\Select::make('lot_id')
                ->label('Animal Lot')
                ->options(fn (?CutBatch $record): array => Lot::selectionOptions($record?->lot_id, (int) ($record?->animals_cut ?? 0)))
                ->searchable()
                ->required()
                ->live()
                ->default(fn () => request()->integer('lot_id') ?: null)
                ->rule('exists:lots,id'),
            Forms\Components\TextInput::make('animals_cut')
                ->label('Animals cut')
                ->numeric()
                ->step(1)
                ->minValue(1)
                ->rule('integer')
                ->required()
                ->default(1)
                ->live(onBlur: true)
                ->maxValue(fn (Forms\Get $get, ?CutBatch $record) => self::availableAnimals($get('lot_id'), $record))
                ->helperText(function (Forms\Get $get, ?CutBatch $record): string {
                    $available = self::availableAnimals($get('lot_id'), $record);

                    if ($available === null) {
                        return 'Choose an Animal Lot to see how many animals are available to cut. The lot label shows the species, live count and purpose.';
                    }

                    return $available.' live animal(s) available in this lot — enter how many are being cut now. Recording a cut reduces the plant\'s live animal stock.';
                }),
            Forms\Components\Repeater::make('cut_rows')
                ->label('Cuts / butchering rows')
                ->helperText('Add one row for each type of butchering — e.g. Animals cut 2 → Leg piece: 2 pcs, 12 kg; then Head: 2 pcs, 3 kg. Pieces in a row cannot exceed the Animals cut. The total kg produced is the sum of the row weights. Use “Add cut row” for more parts.')
                ->schema([
                    Forms\Components\Select::make('part')
                        ->label('Butchering type / cut')
                        ->options(CutBatch::CUT_TYPES)
                        ->required(),
                    Forms\Components\TextInput::make('pieces')
                        ->label('Pieces / qty')
                        ->numeric()
                        ->step(1)
                        ->minValue(1)
                        ->rule('integer')
                        ->maxValue(fn (Forms\Get $get): int => max(1, (int) $get('../../animals_cut')))
                        ->helperText(fn (Forms\Get $get): string => 'Optional — max '.(max(1, (int) $get('../../animals_cut'))).' (the number of Animals cut).'),
                    Forms\Components\TextInput::make('weight_kg')
                        ->label('Weight (kg)')
                        ->numeric()
                        ->inputMode('decimal')
                        ->step('0.001')
                        ->minValue(0)
                        ->required(),
                ])
                ->columns(3)
                ->defaultItems(1)
                ->minItems(1)
                ->addActionLabel('Add cut row')
                ->reorderable(false)
                ->live()
                ->columnSpanFull(),
            Forms\Components\Placeholder::make('cut_totals')
                ->label('Calculated from the butchering rows')
                ->content(function (Forms\Get $get): string {
                    $rows = is_array($get('cut_rows')) ? $get('cut_rows') : [];
                    $count = 0;
                    $pieces = 0;
                    $weight = 0.0;

                    foreach ($rows as $row) {
                        if (! is_array($row) || empty($row['part'])) {
                            continue;
                        }

                        $count++;
                        $pieces += (int) ($row['pieces'] ?? 0);
                        $weight += (float) ($row['weight_kg'] ?? 0);
                    }

                    if ($count === 0) {
                        return 'Add at least one butchering row — the total kg produced is calculated from the row weights.';
                    }

                    return 'Rows: '.$count.' · Total produced: '.number_format($weight, 3).' kg'.($pieces > 0 ? ' · Pieces: '.$pieces : '');
                }),
            Forms\Components\DateTimePicker::make('cut_at')
                ->label('Cut date / time')
                ->default(now()),
            Forms\Components\DatePicker::make('expiry_date')
                ->helperText('Expiry date for the meat produced in this batch (e.g. mince 3 days, sausage 5 days).'),
            Forms\Components\Textarea::make('notes')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('lot.code')->searchable()->sortable()->label('Animal Lot'),
                Tables\Columns\TextColumn::make('lot.species')
                    ->label('Species')
                    ->formatStateUsing(fn (?string $state): string => Lot::SPECIES[$state] ?? ucfirst((string) $state))
                    ->toggleable(),
                Tables\Columns\TextColumn::make('butchering')
                    ->label('Butchering / cuts')
                    ->getStateUsing(fn (CutBatch $record): string => $record->cutSummary(false))
                    ->wrap(),
                Tables\Columns\TextColumn::make('animals_cut')->label('Animals cut')->sortable(),
                Tables\Columns\TextColumn::make('quantity_kg')->numeric(3)->sortable()->label('Produced (kg)'),
                Tables\Columns\TextColumn::make('cut_at')->dateTime()->sortable()->toggleable(),
                Tables\Columns\TextColumn::make('expiry_date')->date()->toggleable(),
            ])
            ->defaultSort('cut_at', 'desc')
            ->actions([
                Tables\Actions\Action::make('trace')
                    ->label('Trace')
                    ->icon('heroicon-m-magnifying-glass')
                    ->tooltip('Open the full trace for this cut batch: source animal lot, manufacturing, distribution and sales.')
                    ->url(fn (CutBatch $record) => TracePage::getUrl(['q' => $record->code])),
                Tables\Actions\Action::make('label')
                    ->label('Label')
                    ->icon('heroicon-m-qr-code')
                    ->tooltip('Open and print this cut batch\'s QR label (code, cut/part and expiry date).')
                    ->url(fn (CutBatch $record) => LabelPage::getUrl(['code' => $record->code, 'type' => 'cut'])),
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
        return 'Cut batch '.$record->code;
    }

    public static function getGlobalSearchResultDetails(\Illuminate\Database\Eloquent\Model $record): array
    {
        return [
            'Animal Lot' => $record->lot?->code ?? '—',
            'Butchering' => $record->cutSummary(false),
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCutBatches::route('/'),
            'create' => Pages\CreateCutBatch::route('/create'),
            'edit' => Pages\EditCutBatch::route('/{record}/edit'),
        ];
    }
}
