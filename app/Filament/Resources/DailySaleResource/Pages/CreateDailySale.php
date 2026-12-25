<?php

namespace App\Filament\Resources\DailySaleResource\Pages;

use App\Filament\Resources\DailySaleResource;
use App\Support\Audit;
use App\Support\StoreScope;
use Filament\Resources\Pages\CreateRecord;

class CreateDailySale extends CreateRecord
{
    protected static string $resource = DailySaleResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $user = auth()->user();

        if (StoreScope::isLocked() && $user?->store_id) {
            $data['store_id'] = $user->store_id;
        }

        $data['created_by'] = $user?->id;

        return $data;
    }

    protected function afterCreate(): void
    {
        Audit::log('created', $this->record, "Daily sale recorded: {$this->record->quantity_kg} kg of ".($this->record->product?->name ?? 'product')." at ".($this->record->store?->name ?? 'shop').'.');
    }
}
