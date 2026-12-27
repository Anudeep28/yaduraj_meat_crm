<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\HasPermissionAccess;
use App\Filament\Pages\LabelPage;
use App\Filament\Pages\TracePage;
use App\Filament\Resources\CutBatchResource\Pages;
use App\Models\CutBatch;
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

    protected static ?string $navigationIcon = 'heroicon-o-scissors';

    protected static ?string $navigationGroup = 'Lifecycle';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('code')
                ->default(fn () => CodeGenerator::make('CUT', CutBatch::class))
                ->required()
                ->maxLength(32)
                ->unique(ignoreRecord: true),
            Forms\Components\Select::make('lot_id')
                ->relationship('lot', 'code')
                ->searchable()
                ->preload()
                ->required(),
            Forms\Components\Select::make('cut_type')
                ->options([
                    'slice' => 'Slice',
                    'mince' => 'Mince',
                    'cube' => 'Cube',
                    'primal' => 'Primal',
                    'trim' => 'Trim',
                ]),
            Forms\Components\TextInput::make('quantity_kg')
                ->label('Quantity (kg)')
                ->numeric()
                ->inputMode('decimal')
                ->required(),
            Forms\Components\DateTimePicker::make('cut_at')->default(now()),
            Forms\Components\DatePicker::make('expiry_date'),
            Forms\Components\Textarea::make('notes')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('lot.code')->searchable()->sortable()->label('Lot'),
                Tables\Columns\TextColumn::make('cut_type')->badge()->toggleable(),
                Tables\Columns\TextColumn::make('quantity_kg')->numeric(3)->sortable(),
                Tables\Columns\TextColumn::make('cut_at')->dateTime()->sortable()->toggleable(),
                Tables\Columns\TextColumn::make('expiry_date')->date()->toggleable(),
            ])
            ->actions([
                Tables\Actions\Action::make('trace')
                    ->label('Trace')
                    ->icon('heroicon-m-magnifying-glass')
                    ->tooltip('Open the full trace for this cut batch: source lot, manufacturing, distribution and sales.')
                    ->url(fn (CutBatch $record) => TracePage::getUrl(['q' => $record->code])),
                Tables\Actions\Action::make('label')
                    ->label('Label')
                    ->icon('heroicon-m-qr-code')
                    ->tooltip('Open and print this cut batch\'s QR label (code, item and expiry date).')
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
            'Lot' => $record->lot?->code ?? '—',
            'Cut type' => $record->cut_type ?? '—',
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
