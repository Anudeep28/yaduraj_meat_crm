<?php

namespace App\Filament\Resources\CutBatchResource\Pages;

use App\Filament\Resources\CutBatchResource;
use App\Support\Audit;
use Filament\Resources\Pages\CreateRecord;

class CreateCutBatch extends CreateRecord
{
    protected static string $resource = CutBatchResource::class;

    protected function afterCreate(): void
    {
        $lot = $this->record->lot;

        Audit::log('created', $this->record, "Cut batch {$this->record->code}: {$this->record->animals_cut} animal(s) cut, {$this->record->quantity_kg} kg produced ({$this->record->cutSummary(false)}) for animal lot {$lot?->code}.");
    }
}
