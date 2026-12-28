<?php

namespace App\Filament\Resources\DeadstockResource\Pages;

use App\Filament\Resources\DeadstockResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDeadstocks extends ListRecords
{
    protected static string $resource = DeadstockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Record deadstock'),
        ];
    }
}
