<?php

namespace App\Filament\Resources\ReorderLevelResource\Pages;

use App\Filament\Resources\ReorderLevelResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditReorderLevel extends EditRecord
{
    protected static string $resource = ReorderLevelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
