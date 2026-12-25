<?php

namespace App\Filament\Resources\DailySaleResource\Pages;

use App\Filament\Pages\DailyRegisterPage;
use App\Filament\Resources\DailySaleResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDailySales extends ListRecords
{
    protected static string $resource = DailySaleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('register')
                ->label('Daily register')
                ->icon('heroicon-m-printer')
                ->color('gray')
                ->url(DailyRegisterPage::getUrl()),
            Actions\CreateAction::make(),
        ];
    }
}
