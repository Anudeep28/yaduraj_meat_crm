<?php

namespace App\Filament\Resources\ManufacturingBatchResource\Pages;

use App\Filament\Resources\ManufacturingBatchResource;
use App\Support\Audit;
use Filament\Resources\Pages\CreateRecord;

class CreateManufacturingBatch extends CreateRecord
{
    protected static string $resource = ManufacturingBatchResource::class;

    protected function afterCreate(): void
    {
        Audit::log('created', $this->record, "Manufacturing batch {$this->record->code} produced for product {$this->record->product?->name}.");
    }
}
