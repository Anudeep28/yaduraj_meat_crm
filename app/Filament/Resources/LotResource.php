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

    public static function getNavigationBadge(): ?string
    {
        $count = Lot::stillToCutCount();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'primary';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Animals still to cut — live animals in lots marked For cutting.';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Animal lot')
                ->description('Live animals added to the plant\'s livestock stock. State moves Live at Plant → Partly Cut → Fully Cut automatically as Cut Batches are recorded (a recall marks it Recalled). Record cutting from the Animal Lots list.')
                ->schema([
                    Forms\Components\TextInput::make('code')
                        ->default(fn () => CodeGenerator::make('LOT', Lot::class))
                        ->required()
                        ->maxLength(32)
                        ->unique(ignoreRecord: true),
                    Forms\Components\Select::make('species')
                        ->options(Lot::SPECIES)
                        ->required()
                        ->live()
                        ->native(false),
                    Forms\Components\Select::make('purpose')
                        ->label('Purpose')
                        ->options(Lot::PURPOSES)
                        ->default('cutting')
                        ->required()
                        ->native(false)
                        ->helperText('"For cutting" animals count as animals to be cut; breeding / rearing lots stay as live stock and are not counted.'),
                    Forms\Components\TextInput::make('animal_count')
                        ->label('Number of animals added')
                        ->numeric()
                        ->step(1)
                        ->minValue(1)
                        ->rule('integer')
                        ->required()
                        ->live(onBlur: true)
                        ->helperText(function (Forms\Get $get): string {
                            $base = 'Live animals added to stock in this lot.';
                            $species = $get('species');

                            if (! $species) {
                                return $base.' Select a species to see how many of that species are already live at the plant.';
                            }

                            $live = Lot::query()->withAnimalStock()->where('species', $species)->get()->sum(fn (Lot $lot) => $lot->remainingAnimals());

                            return $base.' Currently '.number_format($live).' '.strtolower(Lot::SPECIES[$species] ?? $species).' live at the plant.';
                        }),
                    Forms\Components\TextInput::make('live_weight_kg')
                        ->label('Live weight (kg)')
                        ->numeric()
                        ->inputMode('decimal')
                        ->step('0.001')
                        ->helperText('Optional total live weight — used to calculate yield % for the animals actually cut.'),
                ])
                ->columns(2),
            Forms\Components\Section::make('Notes')
                ->schema([
                    Forms\Components\Textarea::make('notes')
                        ->hiddenLabel()
                        ->rows(3)
                        ->columnSpanFull(),
                ]),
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
                    ->sortable(),
                Tables\Columns\TextColumn::make('purpose')
                    ->formatStateUsing(fn (?string $state): string => Lot::PURPOSES[$state] ?? ucfirst((string) $state))
                    ->badge()
                    ->color('gray')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('animal_count')->label('Animals')->sortable()->alignEnd(),
                Tables\Columns\TextColumn::make('to_cut')
                    ->label('To cut')
                    ->getStateUsing(fn (Lot $record): int => $record->toCut())
                    ->alignEnd()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('animals_cut')
                    ->label('Cut')
                    ->getStateUsing(fn (Lot $record): int => $record->animalsCut())
                    ->alignEnd()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('dead_animals')
                    ->label('Dead (deadstock)')
                    ->getStateUsing(fn (Lot $record): int => $record->deadAnimals())
                    ->alignEnd()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('remaining_animals')
                    ->label('Live animals')
                    ->getStateUsing(fn (Lot $record): int => $record->remainingAnimals())
                    ->badge()
                    ->color(fn ($state): string => $state > 0 ? 'success' : 'gray')
                    ->alignEnd(),
                Tables\Columns\TextColumn::make('produced_kg')
                    ->label('Produced (kg)')
                    ->getStateUsing(fn (Lot $record): float => $record->producedKg())
                    ->numeric(3)
                    ->alignEnd(),
                Tables\Columns\TextColumn::make('yield')
                    ->label('Yield %')
                    ->getStateUsing(fn (Lot $record): ?float => $record->yieldPercent())
                    ->formatStateUsing(fn ($state): string => $state === null ? '—' : number_format((float) $state, 1).'%')
                    ->alignEnd()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('cuts')
                    ->label('Cuts / parts')
                    ->getStateUsing(fn (Lot $record): string => implode(', ', $record->cutPartLabels()) ?: '—')
                    ->wrap()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('live_weight_kg')->label('Live wt (kg)')->numeric(3)->toggleable(isToggledHiddenByDefault: true)->alignEnd(),
                Tables\Columns\TextColumn::make('state')
                    ->label('State')
                    ->getStateUsing(fn (Lot $record): string => $record->stateLabel())
                    ->badge()
                    ->color(fn (Lot $record): string => $record->stateColor()),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('purpose')
                    ->label('Purpose')
                    ->options(Lot::PURPOSES),
            ])
            ->actions([
                Tables\Actions\Action::make('cut')
                    ->label('Record cutting')
                    ->icon('heroicon-m-scissors')
                    ->tooltip('Open a new Cut Batch for this animal lot — enter animals cut, butchering rows (type, pieces, weight) and expiry.')
                    ->visible(fn (Lot $record): bool => $record->remainingAnimals() > 0)
                    ->url(fn (Lot $record) => CutBatchResource::getUrl('create', ['lot_id' => $record->id])),
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\Action::make('trace')
                        ->label('Trace')
                        ->icon('heroicon-m-magnifying-glass')
                        ->tooltip('Open the full trace for this animal lot: cutting, manufacturing, distribution and sales.')
                        ->url(fn (Lot $record) => TracePage::getUrl(['q' => $record->code])),
                    Tables\Actions\Action::make('label')
                        ->label('Label')
                        ->icon('heroicon-m-qr-code')
                        ->tooltip('Open and print this animal lot\'s QR label (code and species).')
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
                    ->label('More')
                    ->icon('heroicon-m-ellipsis-horizontal')
                    ->tooltip('More actions — trace, label, record deadstock, edit')
                    ->button()
                    ->color('gray'),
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
            'Purpose' => $record->purposeLabel(),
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
