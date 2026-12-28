<?php

namespace App\Filament\Resources\DeadstockResource\Pages;

use App\Filament\Resources\DeadstockResource;
use App\Support\Audit;
use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;

class CreateDeadstock extends CreateRecord
{
    protected static string $resource = DeadstockResource::class;

    public function getTitle(): string
    {
        return 'Record deadstock';
    }

    public function getBreadcrumb(): string
    {
        return 'Record deadstock';
    }

    protected function getCreateFormAction(): Action
    {
        return parent::getCreateFormAction()->label('Record deadstock');
    }

    protected function getCreateAnotherFormAction(): Action
    {
        return parent::getCreateAnotherFormAction()->label('Record another');
    }

    protected function afterCreate(): void
    {
        Audit::log('created', $this->record, "Deadstock {$this->record->code}: {$this->record->animal_count} animal(s) from animal lot {$this->record->lot?->code}.");
    }
}
