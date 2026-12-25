<?php

namespace App\Filament\Resources\RestockRequestResource\Pages;

use App\Filament\Resources\RestockRequestResource;
use App\Support\Audit;
use App\Support\StoreScope;
use Filament\Resources\Pages\CreateRecord;

class CreateRestockRequest extends CreateRecord
{
    protected static string $resource = RestockRequestResource::class;

    public function mount(): void
    {
        parent::mount();

        $productId = request()->query('product_id');
        $quantity = request()->query('quantity');

        if ($productId || $quantity) {
            $this->form->fill(array_filter([
                'product_id' => $productId ? (int) $productId : null,
                'quantity_kg' => $quantity ? (float) $quantity : null,
            ], fn ($value) => $value !== null));
        }
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $user = auth()->user();

        if (StoreScope::isLocked() && $user?->store_id) {
            $data['store_id'] = $user->store_id;
        }

        $data['requested_by'] = $user?->id;
        $data['requested_at'] = now();
        $data['status'] = 'requested';

        return $data;
    }

    protected function afterCreate(): void
    {
        Audit::log('created', $this->record, "Restock request: {$this->record->quantity_kg} kg of ".($this->record->product?->name ?? 'product').' for '.($this->record->store?->name ?? 'shop').'.');
    }
}
