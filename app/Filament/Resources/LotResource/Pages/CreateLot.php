<?php

namespace App\Filament\Resources\LotResource\Pages;

use App\Filament\Resources\LotResource;
use App\Support\Audit;
use Filament\Resources\Pages\CreateRecord;

class CreateLot extends CreateRecord
{
    protected static string $resource = LotResource::class;

    protected function afterCreate(): void
    {
        Audit::log('created', $this->record, "Animal lot {$this->record->code} added: {$this->record->animal_count} animal(s), purpose {$this->record->purposeLabel()}.");
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
