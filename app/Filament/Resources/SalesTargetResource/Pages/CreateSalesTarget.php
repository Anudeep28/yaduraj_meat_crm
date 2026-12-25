<?php

namespace App\Filament\Resources\SalesTargetResource\Pages;

use App\Filament\Resources\SalesTargetResource;
use App\Models\SalesTarget;
use App\Support\Audit;
use App\Support\StoreScope;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateSalesTarget extends CreateRecord
{
    protected static string $resource = SalesTargetResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $user = auth()->user();

        if (StoreScope::isLocked() && $user?->store_id) {
            $data['store_id'] = $user->store_id;
        }

        return $data;
    }

    protected function handleRecordCreation(array $data): Model
    {
        // One target per shop + month: creating an existing pair updates it.
        return SalesTarget::updateOrCreate(
            [
                'store_id' => $data['store_id'],
                'month' => $data['month'],
            ],
            [
                'target_amount' => $data['target_amount'],
            ]
        );
    }

    protected function afterCreate(): void
    {
        Audit::log('created', $this->record, 'Sales target: '.($this->record->store?->name ?? 'shop').' '.$this->record->month?->format('F Y').' = ₹'.$this->record->target_amount.'.');
    }
}
