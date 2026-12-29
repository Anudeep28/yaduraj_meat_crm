<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\HasPermissionAccess;
use App\Filament\Resources\RecallResource\Pages;
use App\Models\Lot;
use App\Models\Recall;
use App\Support\CodeGenerator;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RecallResource extends Resource
{
    use HasPermissionAccess;

    protected static ?string $model = Recall::class;

    protected static ?string $permissionKey = 'recalls';

    protected static ?string $navigationIcon = 'heroicon-o-exclamation-triangle';

    protected static ?string $navigationGroup = 'Quality & Safety';

    protected static ?int $navigationSort = 2;

    public static function getNavigationBadge(): ?string
    {
        $count = Recall::query()
            ->whereIn('status', ['open', 'investigating'])
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Open recalls needing action (Open or Investigating).';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Details')
                ->schema([
                    Forms\Components\TextInput::make('code')
                        ->default(fn () => CodeGenerator::make('RCL', Recall::class))
                        ->required()
                        ->maxLength(32)
                        ->unique(ignoreRecord: true),
                    Forms\Components\Select::make('status')
                        ->options(Recall::STATUSES)
                        ->default('open')
                        ->required(),
                    Forms\Components\Select::make('lot_id')
                        ->relationship('lot', 'code')
                        ->getOptionLabelFromRecordUsing(fn (Lot $record): string => $record->selectLabel())
                        ->searchable()
                        ->preload()
                        ->nullable()
                        ->label('Affected animal lot'),
                    Forms\Components\Select::make('product_id')
                        ->relationship('product', 'name')
                        ->searchable()
                        ->preload()
                        ->nullable()
                        ->label('Affected product'),
                    Forms\Components\Textarea::make('reason')->required()->columnSpanFull(),
                ])
                ->columns(2),
            Forms\Components\Section::make('Timeline')
                ->schema([
                    Forms\Components\DateTimePicker::make('initiated_at')->default(now()),
                    Forms\Components\DateTimePicker::make('completed_at'),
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
                Tables\Columns\TextColumn::make('lot.code')->searchable()->placeholder('—')->label('Animal lot'),
                Tables\Columns\TextColumn::make('product.name')->searchable()->placeholder('—')->label('Product'),
                Tables\Columns\TextColumn::make('reason')->limit(50)->toggleable(),
                    Tables\Columns\TextColumn::make('status')->badge()->color(fn (string $state): string => match ($state) {
                        'open' => 'danger',
                        'investigating' => 'warning',
                        'completed' => 'success',
                        'cancelled' => 'gray',
                        default => 'gray',
                }),
                Tables\Columns\TextColumn::make('initiated_at')->dateTime()->sortable(),
            ])
            ->defaultSort('initiated_at', 'desc')
            ->actions([
                Tables\Actions\Action::make('complete')
                    ->label('Complete')
                    ->tooltip('Mark this recall as Completed (sets the completed date). It no longer counts as an open recall.')
                    ->icon('heroicon-m-check-circle')
                    ->visible(fn (Recall $record) => ! in_array($record->status, ['completed', 'cancelled']))
                    ->requiresConfirmation()
                    ->action(fn (Recall $record) => $record->update(['status' => 'completed', 'completed_at' => now()])),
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
            'index' => Pages\ListRecalls::route('/'),
            'create' => Pages\CreateRecall::route('/create'),
            'edit' => Pages\EditRecall::route('/{record}/edit'),
        ];
    }
}
