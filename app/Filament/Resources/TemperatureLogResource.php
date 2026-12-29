<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\HasPermissionAccess;
use App\Filament\Resources\TemperatureLogResource\Pages;
use App\Models\TemperatureLog;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TemperatureLogResource extends Resource
{
    use HasPermissionAccess;

    protected static ?string $model = TemperatureLog::class;

    protected static ?string $permissionKey = 'temperature_logs';

    protected static ?string $navigationIcon = 'heroicon-o-beaker';

    protected static ?string $navigationGroup = 'Quality & Safety';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Temperature reading')
                ->schema([
                    Forms\Components\Select::make('location')
                        ->options(TemperatureLog::LOCATIONS)
                        ->required(),
                    Forms\Components\TextInput::make('temperature_c')
                        ->label('Temperature (°C)')
                        ->numeric()
                        ->inputMode('decimal')
                        ->required(),
                    Forms\Components\DateTimePicker::make('logged_at')->default(now())->required(),
                    Forms\Components\Textarea::make('notes')->columnSpanFull(),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('logged_at')->dateTime()->sortable(),
                Tables\Columns\TextColumn::make('location')
                    ->formatStateUsing(fn (?string $state): string => TemperatureLog::locationLabelFor($state))
                    ->badge()
                    ->color('info'),
                Tables\Columns\TextColumn::make('temperature_c')->label('Temp (°C)')->sortable()
                    ->color(fn (TemperatureLog $record): string => $record->isExcursion() ? 'danger' : 'info')
                    ->icon(fn (TemperatureLog $record): ?string => $record->isExcursion() ? 'heroicon-m-exclamation-triangle' : null)
                    ->tooltip(fn (TemperatureLog $record): ?string => $record->isExcursion()
                        ? 'Outside the safe cold-chain range ('.TemperatureLog::SAFE_MIN_C.'°C to '.TemperatureLog::SAFE_MAX_C.'°C).'
                        : null)
                    ->alignEnd(),
                Tables\Columns\TextColumn::make('recorder.name')->label('Recorded by')->toggleable(),
                Tables\Columns\TextColumn::make('notes')->limit(40)->toggleable(),
            ])
            ->defaultSort('logged_at', 'desc')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListTemperatureLogs::route('/'),
            'create' => Pages\CreateTemperatureLog::route('/create'),
            'edit' => Pages\EditTemperatureLog::route('/{record}/edit'),
        ];
    }
}
