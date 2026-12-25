<?php

namespace App\Filament\Resources\TemperatureLogResource\Pages;

use App\Filament\Resources\TemperatureLogResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTemperatureLogs extends ListRecords
{
    protected static string $resource = TemperatureLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
