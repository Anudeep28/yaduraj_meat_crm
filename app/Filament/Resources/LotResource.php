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

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Placeholder::make('intake_note')
                ->hiddenLabel()
                ->content('An Animal Lot adds live animals to the plant\'s livestock stock. When animals are cut, record the butchering rows, weight and expiry on a Cut Batch â€” use â€œRecord cuttingâ€ on the Animal Lots list.')
                ->columnSpanFull(),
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
                ->helperText('Why are these animals being added to the plant? "For cutting" animals count as animals to be cut; breeding / rearing lots stay as live animals and are not counted as to-cut.'),
            Forms\Components\TextInput::make('animal_count')
                ->label('Number of animals added')
                ->numeric()
                ->step(1)
                ->minValue(1)
                ->rule('integer')
                ->required()
                ->live(onBlur: true)
                ->helperText(function (Forms\Get $get): string {
                    $base = 'How many live animals are being added to the plant\'s livestock stock in this lot?';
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
                ->helperText('Optional total live weight of this lot. Used to calculate yield % for the animals actually cut.'),
            Forms\Components\Select::make('status')
                ->options(Lot::STATUSES)
                ->default('live')
                ->required()
                ->helperText('A new lot starts "Live at Plant"; recording a Cut Batch moves the lot to "Cut".'),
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
                    ->sortable(),
                Tables\Columns\TextColumn::make('purpose')
                    ->formatStateUsing(fn (?string $state): string => Lot::PURPOSES[$state] ?? ucfirst((string) $state))
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'cutting' => 'warning',
                        'breeding' => 'success',
                        'rearing' => 'info',
                        default => 'gray',
                    })
                    ->toggleable(),
                Tables\Columns\TextColumn::make('animal_count')->label('Animals')->sortable(),
                Tables\Columns\TextColumn::make('to_cut')
                    ->label('To cut')
                    ->getStateUsing(fn (Lot $record): int => $record->toCut())
                    ->toggleable(),
                Tables\Columns\TextColumn::make('animals_cut')
                    ->label('Cut')
                    ->getStateUsing(fn (Lot $record): int => $record->animalsCut())
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('dead_animals')
                    ->label('Dead (deadstock)')
                    ->getStateUsing(fn (Lot $record): int => $record->deadAnimals())
                    ->toggleable(isToggledHiddenByDefault: true),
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
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('cuts')
                    ->label('Cuts / parts')
                    ->getStateUsing(fn (Lot $record): string => implode(', ', $record->cutPartLabels()) ?: '—')
                    ->wrap()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('live_weight_kg')->label('Live wt (kg)')->numeric(3)->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('status')
                    ->formatStateUsing(fn (?string $state): string => Lot::STATUSES[$state] ?? ucfirst((string) $state))
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'live' => 'success',
                        'cut' => 'info',
                        'in_manufacturing' => 'warning',
                        'completed' => 'success',
                        'recalled' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('purpose')
                    ->label('Purpose')
                    ->options(Lot::PURPOSES),
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options(Lot::STATUSES),
            ])
            ->actions([
                Tables\Actions\Action::make('cut')
                    ->label('Record cutting')
                    ->icon('heroicon-m-scissors')
                    ->tooltip('Open a new Cut Batch for this animal lot â€” enter animals cut, butchering rows (type, pieces, weight) and expiry.')
                    ->visible(fn (Lot $record): bool => $record->remainingAnimals() > 0)
                    ->url(fn (Lot $record) => CutBatchResource::getUrl('create', ['lot_id' => $record->id])),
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
            'Animals' => $record->animal_count.' Â· '.$record->remainingAnimals().' live',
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

