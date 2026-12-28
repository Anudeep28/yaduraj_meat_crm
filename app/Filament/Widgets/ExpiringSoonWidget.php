<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\ExpiryTrackerPage;
use App\Filament\Resources\CutBatchResource;
use App\Filament\Resources\LotResource;
use App\Filament\Resources\ManufacturingBatchResource;
use App\Models\CutBatch;
use App\Models\Lot;
use App\Models\ManufacturingBatch;
use App\Support\StoreScope;
use Carbon\Carbon;
use Filament\Widgets\Widget;

class ExpiringSoonWidget extends Widget
{
    protected static string $view = 'filament.widgets.expiring-soon';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 7;

    public array $items = [];

    public static function canView(): bool
    {
        return ! StoreScope::isLocked();
    }

    public function mount(): void
    {
        $today = now()->startOfDay();
        $cutoff = $today->copy()->addDays(7)->toDateString();
        $items = [];

        $add = function (string $type, string $code, string $detail, $expiry, string $url) use (&$items, $today) {
            if (! $expiry) {
                return;
            }

            $items[] = [
                'type' => $type,
                'code' => $code,
                'detail' => $detail,
                'expiry' => $expiry,
                'days' => (int) $today->diffInDays(Carbon::parse($expiry), false),
                'url' => $url,
            ];
        };

        foreach (Lot::query()->whereNotNull('expiry_date')->where('expiry_date', '<=', $cutoff)->where('status', '!=', 'recalled')->get() as $lot) {
            $add('Animal lot', $lot->code, $lot->speciesLabel().' · '.$lot->animal_count.' animals', $lot->expiry_date?->toDateString(), LotResource::getUrl('edit', ['record' => $lot->id]));
        }

        foreach (CutBatch::query()->whereNotNull('expiry_date')->where('expiry_date', '<=', $cutoff)->with('lot')->get() as $cut) {
            $add('Cut batch', $cut->code, ($cut->lot?->code ?? '—').' · '.$cut->cutTypeLabel(), $cut->expiry_date?->toDateString(), CutBatchResource::getUrl('edit', ['record' => $cut->id]));
        }

        foreach (ManufacturingBatch::query()->whereNotNull('expiry_date')->where('expiry_date', '<=', $cutoff)->with('product')->get() as $mfg) {
            $add('Mfg batch', $mfg->code, $mfg->product?->name ?? '—', $mfg->expiry_date?->toDateString(), ManufacturingBatchResource::getUrl('edit', ['record' => $mfg->id]));
        }

        usort($items, fn ($a, $b) => $a['expiry'] <=> $b['expiry']);
        $this->items = $items;
    }

    public function getTrackerUrl(): string
    {
        return ExpiryTrackerPage::getUrl();
    }
}
