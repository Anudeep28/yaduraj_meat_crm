<?php

namespace App\Filament\Resources\DeadstockResource\Pages;

use App\Filament\Resources\DeadstockResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDeadstock extends EditRecord
{
    protected static string $resource = DeadstockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
