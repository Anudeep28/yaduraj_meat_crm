<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\HasPermissionAccess;
use App\Filament\Resources\DeadstockResource\Pages;
use App\Models\Deadstock;
use App\Models\Lot;
use App\Support\CodeGenerator;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DeadstockResource extends Resource
{
    use HasPermissionAccess;

    protected static ?string $model = Deadstock::class;

    protected static ?string $permissionKey = 'deadstocks';

    protected static function viewRoles(): array
    {
        return ['admin', 'plant-manager'];
    }

    protected static ?string $modelLabel = 'Deadstock';

    protected static ?string $pluralModelLabel = 'Deadstock';

    protected static ?string $navigationLabel = 'Deadstock';

    protected static ?string $navigationIcon = 'heroicon-o-exclamation-triangle';

    protected static ?string $navigationGroup = 'Livestock';

    protected static ?int $navigationSort = 3;

    /**
     * Live animals available to record as deadstock (add back this record's own
     * count when editing, because it is already included in deadAnimals()).
     */
    public static function availableAnimals($lotId, ?Deadstock $record = null): ?int
    {
        if (! $lotId) {
            return null;
        }

        $lot = Lot::find($lotId);

        if (! $lot) {
            return null;
        }

        $extra = ($record && (int) $record->lot_id === (int) $lotId) ? (int) $record->animal_count : 0;

        return $lot->remainingAnimals() + $extra;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Record details')
                ->schema([
                    Forms\Components\TextInput::make('code')
                        ->default(fn () => CodeGenerator::make('DS', Deadstock::class))
                        ->required()
                        ->maxLength(32)
                        ->unique(ignoreRecord: true),
                    Forms\Components\DateTimePicker::make('recorded_at')->default(now())->required(),
                ])
                ->columns(2),
            Forms\Components\Section::make('Loss details')
                ->schema([
                    Forms\Components\Select::make('lot_id')
                        ->label('Animal Lot')
                        ->options(fn (?Deadstock $record): array => Lot::selectionOptions($record?->lot_id, (int) ($record?->animal_count ?? 0)))
                        ->searchable()
                        ->required()
                        ->live()
                        ->default(fn () => request()->integer('lot_id') ?: null)
                        ->rule('exists:lots,id')
                        ->columnSpanFull()
                        ->helperText(function (Forms\Get $get, ?Deadstock $record): string {
                            $available = self::availableAnimals($get('lot_id'), $record);

                            if ($available === null) {
                                return 'Choose the animal lot the animals belonged to — each option shows the code, species and live count.';
                            }

                            $lot = Lot::query()->withAnimalStock()->find($get('lot_id'));

                            return ($lot ? $lot->selectLabel().' — ' : '').$available.' live animal(s) can be recorded as deadstock.';
                        }),
                    Forms\Components\TextInput::make('animal_count')
                        ->label('Animals died')
                        ->numeric()
                        ->step(1)
                        ->minValue(1)
                        ->rule('integer')
                        ->required()
                        ->maxValue(fn (Forms\Get $get, ?Deadstock $record) => self::availableAnimals($get('lot_id'), $record))
                        ->helperText('Number of animals from this lot that died before cutting.'),
                    Forms\Components\TextInput::make('weight_kg')
                        ->label('Approx. weight (kg)')
                        ->numeric()
                        ->inputMode('decimal')
                        ->step('0.001')
                        ->helperText('Optional — approximate live weight lost.'),
                    Forms\Components\Select::make('reason')
                        ->options(Deadstock::REASONS)
                        ->required(),
                    Forms\Components\Textarea::make('notes')->columnSpanFull(),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('recorded_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('lot.code')->searchable()->sortable()->label('Animal Lot'),
                Tables\Columns\TextColumn::make('lot.species')
                    ->label('Species')
                    ->formatStateUsing(fn (?string $state): string => Lot::SPECIES[$state] ?? ucfirst((string) $state))
                    ->toggleable(),
                Tables\Columns\TextColumn::make('animal_count')->label('Animals')->sortable()->alignEnd(),
                Tables\Columns\TextColumn::make('weight_kg')->label('Weight (kg)')->numeric(3)->toggleable()->alignEnd(),
                Tables\Columns\TextColumn::make('reason')
                    ->formatStateUsing(fn (?string $state): string => Deadstock::REASONS[$state] ?? ucfirst((string) $state))
                    ->badge()
                    ->color('danger'),
                Tables\Columns\TextColumn::make('recorded_at')->dateTime()->sortable(),
                Tables\Columns\TextColumn::make('notes')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('creator.name')->label('Recorded by')->toggleable(isToggledHiddenByDefault: true),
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
        return ['code'];
    }

    public static function getGlobalSearchResultTitle(\Illuminate\Database\Eloquent\Model $record): string
    {
        return 'Deadstock '.$record->code;
    }

    public static function getGlobalSearchResultDetails(\Illuminate\Database\Eloquent\Model $record): array
    {
        return [
            'Animal Lot' => $record->lot?->code ?? '—',
            'Reason' => $record->reasonLabel(),
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDeadstocks::route('/'),
            'create' => Pages\CreateDeadstock::route('/create'),
            'edit' => Pages\EditDeadstock::route('/{record}/edit'),
        ];
    }
}
