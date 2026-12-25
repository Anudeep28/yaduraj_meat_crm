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

        if ($lot && in_array($lot->status, ['received', 'in_cutting'])) {
            $lot->update(['status' => 'cut']);
        }

        Audit::log('created', $this->record, "Cut batch {$this->record->code} created for lot {$lot?->code}.");
    }
}
