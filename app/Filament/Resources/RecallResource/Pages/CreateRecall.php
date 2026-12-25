<?php

namespace App\Filament\Resources\RecallResource\Pages;

use App\Filament\Resources\RecallResource;
use App\Support\Audit;
use Filament\Resources\Pages\CreateRecord;

class CreateRecall extends CreateRecord
{
    protected static string $resource = RecallResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['initiated_by'] = auth()->id();

        return $data;
    }

    protected function afterCreate(): void
    {
        if ($lot = $this->record->lot) {
            $lot->update(['status' => 'recalled']);
        }

        Audit::log('created', $this->record, "Recall {$this->record->code} initiated: {$this->record->reason}");
    }
}
