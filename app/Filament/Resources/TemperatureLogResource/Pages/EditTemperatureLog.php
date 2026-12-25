<?php

namespace App\Filament\Resources\TemperatureLogResource\Pages;

use App\Filament\Resources\TemperatureLogResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTemperatureLog extends EditRecord
{
    protected static string $resource = TemperatureLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
