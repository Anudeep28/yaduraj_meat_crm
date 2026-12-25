<?php

namespace App\Filament\Resources\TemperatureLogResource\Pages;

use App\Filament\Resources\TemperatureLogResource;
use App\Support\Audit;
use Filament\Resources\Pages\CreateRecord;

class CreateTemperatureLog extends CreateRecord
{
    protected static string $resource = TemperatureLogResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['recorded_by'] = auth()->id();

        return $data;
    }

    protected function afterCreate(): void
    {
        Audit::log('created', $this->record, "Temperature logged: {$this->record->temperature_c}°C at {$this->record->location}.");
    }
}
