<?php

namespace App\Filament\Pages;

use App\Services\TraceService;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Page;

class TracePage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-magnifying-glass-circle';

    protected static ?string $navigationGroup = 'Traceability';

    protected static ?string $navigationLabel = 'Trace';

    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.pages.trace';

    public function getTitle(): string
    {
        return 'Trace';
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['admin', 'plant-manager', 'shop-manager']) ?? false;
    }

    public ?array $data = [];

    public ?array $trace = null;

    public ?string $error = null;

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('query')
                    ->label('Animal lot / cut / manufacturing code, order number, or SKU')
                    ->placeholder('e.g. LOT2412230001')
                    ->required(),
            ])
            ->statePath('data')
            ->columns(1);
    }

    public function search(): void
    {
        $query = $this->data['query'] ?? '';

        $this->trace = app(TraceService::class)->resolve($query);
        $this->error = $this->trace ? null : "No record found for \"{$query}\".";
    }
}
