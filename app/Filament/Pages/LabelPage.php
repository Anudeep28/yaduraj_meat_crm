<?php

namespace App\Filament\Pages;

use App\Models\CutBatch;
use App\Models\Lot;
use App\Models\ManufacturingBatch;
use App\Support\Qr;
use Filament\Pages\Page;

class LabelPage extends Page
{
    protected static string $view = 'filament.pages.label';

    protected static bool $shouldRegisterNavigation = false;

    public ?string $code = null;

    public ?string $type = null;

    public ?string $qr = null;

    public ?string $label = null;

    public ?string $expiry = null;

    public ?string $itemName = null;

    public function mount(): void
    {
        $this->code = request()->query('code');
        $this->type = request()->query('type', 'lot');

        $this->label = match ($this->type) {
            'cut' => 'Cut Batch',
            'mfg' => 'Manufacturing Batch',
            default => 'Animal Lot',
        };

        if ($this->code) {
            $this->qr = Qr::dataUri($this->code, 260);

            $record = match ($this->type) {
                'cut' => CutBatch::where('code', $this->code)->with('lot')->first(),
                'mfg' => ManufacturingBatch::where('code', $this->code)->with('product')->first(),
                default => Lot::where('code', $this->code)->first(),
            };

            $this->expiry = $record?->expiry_date?->toDateString();

            $this->itemName = match ($this->type) {
                'cut' => $record ? $record->cutTypeLabel().($record->lot ? ' · '.$record->lot->code : '') : null,
                'mfg' => $record?->product?->name,
                default => $record?->species ? $record->speciesLabel().' · '.$record->animal_count.' animals' : null,
            };
        }
    }
}
