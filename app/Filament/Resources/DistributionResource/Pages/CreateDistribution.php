<?php

namespace App\Filament\Resources\DistributionResource\Pages;

use App\Filament\Resources\DistributionResource;
use App\Models\Store;
use App\Support\Audit;
use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;

class CreateDistribution extends CreateRecord
{
    protected static string $resource = DistributionResource::class;

    public function getTitle(): string
    {
        return 'Ship Distribution';
    }

    public function getBreadcrumb(): string
    {
        return 'Ship';
    }

    protected function getCreateFormAction(): Action
    {
        return parent::getCreateFormAction()->label('Ship');
    }

    protected function getCreateAnotherFormAction(): Action
    {
        return parent::getCreateAnotherFormAction()->label('Ship another');
    }

    protected function afterCreate(): void
    {
        Audit::log('created', $this->record, "Distribution {$this->record->code} prepared to ship from ".Store::plantName()." to {$this->record->toStore?->name}.");
    }
}
