<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\HasPermissionAccess;
use App\Filament\Pages\LabelPage;
use App\Filament\Pages\TracePage;
use App\Filament\Resources\LotResource\Pages;
use App\Models\CutBatch;
use App\Models\Lot;
use App\Support\CodeGenerator;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class LotResource extends Resource
{
    use HasPermissionAccess;

    protected static ?string $model = Lot::class;

    protected static ?string $permissionKey = 'lots';

    protected static function viewRoles(): array
    {
        return ['admin', 'plant-manager'];
    }

    protected static ?string $slug = 'animal-lots';

    protected static ?string $modelLabel = 'Animal Lot';

    protected static ?string $pluralModelLabel = 'Animal Lots';

    protected static ?string $navigationLabel = 'Animal Lots';

    protected static ?string $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationGroup = 'Livestock';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('code')
                ->default(fn () => CodeGenerator::make('LOT', Lot::class))
                ->required()
                ->maxLength(32)
                ->unique(ignoreRecord: true),
            Forms\Components\Select::make('species')
                ->options(Lot::SPECIES)
                ->required()
                ->native(false),
            Forms\Components\TextInput::make('animal_count')
                ->label('Number of animals')
                ->numeric()
                ->step(1)
                ->minValue(1)
                ->rule('integer')
                ->required()
                ->live(onBlur: true)
                ->helperText('How many live animals are in this animal lot?'),
            Forms\Components\TextInput::make('animals_to_cut')
                ->label('Animals to be cut')
                ->numeric()
                ->step(1)
                ->minValue(0)
                ->rule('integer')
                ->required()
                ->maxValue(fn (Forms\Get $get) => max(0, (int) $get('animal_count')))
                ->helperText(fn (Forms\Get $get) => ($get('animal_count')
                    ? 'How many of these animals will be cut? Cannot exceed the number of animals ('.(int) $get('animal_count').').'
                    : 'Enter the number of animals first — animals to cut cannot exceed it.')),
            Forms\Components\Select::make('cut_parts')
                ->label('Cuts / parts to prepare')
                ->options(CutBatch::CUT_TYPES)
                ->multiple()
                ->required()
                ->helperText('Select every cut to prepare from these animals — e.g. leg piece, head, loin, belly / ribs, offal.'),
            Forms\Components\TextInput::make('live_weight_kg')
                ->label('Live weight (kg)')
                ->numeric()
                ->inputMode('decimal')
                ->step('0.001')
                ->helperText('Optional. Used to calculate yield % (meat produced ÷ live weight).'),
            Forms\Components\DatePicker::make('slaughter_date'),
            Forms\Components\DatePicker::make('expiry_date'),
            Forms\Components\Select::make('status')
                ->options(Lot::STATUSES)
                ->default('in_cutting')
                ->required(),
            Forms\Components\Textarea::make('notes')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->withAnimalStock())
            ->defaultSort('code', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('species')
                    ->formatStateUsing(fn (?string $state): string => Lot::SPECIES[$state] ?? ucfirst((string) $state))
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('animal_count')->label('Animals')->sortable(),
                Tables\Columns\TextColumn::make('animals_to_cut')->label('To cut')->sortable()->toggleable(),
                Tables\Columns\TextColumn::make('animals_cut')
                    ->label('Cut')
                    ->getStateUsing(fn (Lot $record): int => $record->animalsCut())
                    ->toggleable(),
                Tables\Columns\TextColumn::make('dead_animals')
                    ->label('Dead (deadstock)')
                    ->getStateUsing(fn (Lot $record): int => $record->deadAnimals())
                    ->toggleable(),
                Tables\Columns\TextColumn::make('remaining_animals')
                    ->label('Live animals')
                    ->getStateUsing(fn (Lot $record): int => $record->remainingAnimals())
                    ->badge()
                    ->color(fn ($state): string => $state > 0 ? 'success' : 'gray'),
                Tables\Columns\TextColumn::make('produced_kg')
                    ->label('Produced (kg)')
                    ->getStateUsing(fn (Lot $record): float => $record->producedKg())
                    ->numeric(3),
                Tables\Columns\TextColumn::make('yield')
                    ->label('Yield %')
                    ->getStateUsing(fn (Lot $record): ?float => $record->yieldPercent())
                    ->formatStateUsing(fn ($state): string => $state === null ? '—' : number_format((float) $state, 1).'%')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('cut_parts')
                    ->label('Cuts / parts')
                    ->getStateUsing(fn (Lot $record): string => implode(', ', $record->cutPartLabels()) ?: '—')
                    ->wrap()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('live_weight_kg')->label('Live wt (kg)')->numeric(3)->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('expiry_date')->label('Expiry')->date()->sortable()->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('status')
                    ->formatStateUsing(fn (?string $state): string => Lot::STATUSES[$state] ?? ucfirst((string) $state))
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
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
                    ->tooltip('Open the full trace for this animal lot: cutting, manufacturing, distribution and sales.')
                    ->url(fn (Lot $record) => TracePage::getUrl(['q' => $record->code])),
                Tables\Actions\Action::make('label')
                    ->label('Label')
                    ->icon('heroicon-m-qr-code')
                    ->tooltip('Open and print this animal lot\'s QR label (code, species and expiry date).')
                    ->url(fn (Lot $record) => LabelPage::getUrl(['code' => $record->code, 'type' => 'lot'])),
                Tables\Actions\Action::make('deadstock')
                    ->label('Record deadstock')
                    ->icon('heroicon-m-exclamation-triangle')
                    ->color('danger')
                    ->tooltip('Record animals from this lot that died before cutting. Dead animals are removed from the plant\'s live animal stock.')
                    ->visible(fn (Lot $record): bool => $record->remainingAnimals() > 0)
                    ->url(fn (Lot $record) => DeadstockResource::getUrl('create', ['lot_id' => $record->id])),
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
        return ['code', 'species'];
    }

    public static function getGlobalSearchResultTitle(\Illuminate\Database\Eloquent\Model $record): string
    {
        return 'Animal Lot '.$record->code;
    }

    public static function getGlobalSearchResultDetails(\Illuminate\Database\Eloquent\Model $record): array
    {
        return [
            'Species' => $record->speciesLabel(),
            'Animals' => $record->animal_count.' · '.$record->remainingAnimals().' live',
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
