<?php

namespace App\Filament\Resources\ReorderLevelResource\Pages;

use App\Filament\Resources\ReorderLevelResource;
use App\Models\StoreReorderLevel;
use App\Support\Audit;
use App\Support\StoreScope;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateReorderLevel extends CreateRecord
{
    protected static string $resource = ReorderLevelResource::class;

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
        // One threshold per shop + product: creating an existing pair updates it.
        return StoreReorderLevel::updateOrCreate(
            [
                'store_id' => $data['store_id'],
                'product_id' => $data['product_id'],
            ],
            [
                'reorder_level' => $data['reorder_level'],
            ]
        );
    }

    protected function afterCreate(): void
    {
        Audit::log('created', $this->record, "Shop reorder level set: {$this->record->product?->name} at {$this->record->store?->name} = {$this->record->reorder_level} kg.");
    }
}
