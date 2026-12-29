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
            Forms\Components\Select::make('location')
                ->options([
                    'cold_room' => 'Cold Room',
                    'plant_chiller' => 'Plant Chiller',
                    'vehicle' => 'Vehicle / Transport',
                    'store_chiller' => 'Store Chiller',
                    'other' => 'Other',
                ])
                ->required(),
            Forms\Components\TextInput::make('temperature_c')
                ->label('Temperature (°C)')
                ->numeric()
                ->inputMode('decimal')
                ->required(),
            Forms\Components\DateTimePicker::make('logged_at')->default(now())->required(),
            Forms\Components\Textarea::make('notes')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('logged_at')->dateTime()->sortable(),
                Tables\Columns\TextColumn::make('location')->badge()->color('info'),
                Tables\Columns\TextColumn::make('temperature_c')->label('Temp (°C)')->sortable()
                    ->color(fn (float $state): string => ($state > 7 || $state < -1) ? 'danger' : 'info')
                    ->icon(fn (float $state): ?string => ($state > 7 || $state < -1) ? 'heroicon-m-exclamation-triangle' : null)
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
