<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use App\Support\Audit;
use App\Support\StoreScope;
use Filament\Resources\Pages\CreateRecord;

class CreateOrder extends CreateRecord
{
    protected static string $resource = OrderResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (StoreScope::isLocked() && auth()->user()?->store_id) {
            $data['store_id'] = auth()->user()->store_id;
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        $this->record->recalculateTotals();

        Audit::log('created', $this->record, "Order {$this->record->order_number} created at {$this->record->store?->name}.");
    }
}
