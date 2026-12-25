<?php

namespace App\Filament\Resources\DistributionResource\Pages;

use App\Filament\Resources\DistributionResource;
use App\Support\Audit;
use Filament\Resources\Pages\CreateRecord;

class CreateDistribution extends CreateRecord
{
    protected static string $resource = DistributionResource::class;

    protected function afterCreate(): void
    {
        Audit::log('created', $this->record, "Distribution {$this->record->code} created for {$this->record->toStore?->name}.");
    }
}
