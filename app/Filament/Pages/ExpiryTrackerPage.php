<?php

namespace App\Filament\Pages;

use App\Filament\Resources\CutBatchResource;
use App\Filament\Resources\LotResource;
use App\Filament\Resources\ManufacturingBatchResource;
use App\Models\CutBatch;
use App\Models\Lot;
use App\Models\ManufacturingBatch;
use App\Models\Product;
use App\Models\Store;
use App\Services\InventoryService;
use App\Support\StoreScope;
use Carbon\Carbon;
use Filament\Pages\Page;

class ExpiryTrackerPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationGroup = 'Inventory';

    protected static ?string $navigationLabel = 'Expiry Tracker';

    protected static ?int $navigationSort = 7;

    protected static string $view = 'filament.pages.expiry-tracker';

    public array $stockRows = [];

    public array $batchRows = [];

    public array $summary = ['expired' => 0, 'd3' => 0, 'd7' => 0];

    public bool $locked = false;

    public string $scopeLabel = '';

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['admin', 'plant-manager', 'shop-manager']) ?? false;
    }

    public function mount(): void
    {
        $this->locked = StoreScope::isLocked();

        $scopes = [];

        if ($this->locked) {
            $shop = Store::find(StoreScope::lockedStoreId());

            if ($shop) {
                $scopes[] = ['id' => $shop->id, 'name' => $shop->name];
            }

            $this->scopeLabel = $shop?->name ?? 'My shop';
        } else {
            foreach (Store::shops()->orderBy('name')->get() as $shop) {
                $scopes[] = ['id' => $shop->id, 'name' => $shop->name];
            }

            $scopes[] = ['id' => null, 'name' => 'Plant / Warehouse'];
            $this->scopeLabel = 'All shops & plant';
        }

        $today = now()->startOfDay();
        $windowEnd = $today->copy()->addDays(30)->toDateString();
        $products = Product::query()->where('is_active', true)->orderBy('name')->get(['id', 'name', 'unit']);

        $rows = [];
        $summary = ['expired' => 0, 'd3' => 0, 'd7' => 0];

        foreach ($scopes as $scope) {
            foreach ($products as $product) {
                foreach (InventoryService::stockLayers($scope['id'], $product->id) as $layer) {
                    if ($layer['remaining'] <= 0.0005 || ! $layer['expiry_date'] || $layer['expiry_date'] > $windowEnd) {
                        continue;
                    }

                    $days = (int) $today->diffInDays(Carbon::parse($layer['expiry_date']), false);

                    $rows[] = [
                        'location' => $scope['name'],
                        'product' => $product->name,
                        'batch' => $layer['code'] ?? '—',
                        'remaining' => $layer['remaining'],
                        'unit' => $product->unit,
                        'expiry' => $layer['expiry_date'],
                        'days' => $days,
                        'status' => $days < 0 ? 'expired' : ($days <= 7 ? 'soon' : 'ok'),
                    ];

                    if ($days < 0) {
                        $summary['expired']++;
                    } elseif ($days <= 3) {
                        $summary['d3']++;
                    } elseif ($days <= 7) {
                        $summary['d7']++;
                    }
                }
            }
        }

        usort($rows, fn ($a, $b) => [$a['expiry'], $a['location'], $a['product']] <=> [$b['expiry'], $b['location'], $b['product']]);

        $this->stockRows = $rows;
        $this->summary = $summary;

        // Lot / batch register (admin & plant): next 14 days.
        if (! $this->locked) {
            $cutoff = $today->copy()->addDays(14)->toDateString();
            $batchRows = [];

            $add = function (string $type, string $code, string $detail, $expiry, string $url) use (&$batchRows, $today, $cutoff) {
                if (! $expiry || $expiry > $cutoff) {
                    return;
                }

                $batchRows[] = [
                    'type' => $type,
                    'code' => $code,
                    'detail' => $detail,
                    'expiry' => $expiry,
                    'days' => (int) $today->diffInDays(Carbon::parse($expiry), false),
                    'url' => $url,
                ];
            };

            foreach (Lot::query()->whereNotNull('expiry_date')->where('status', '!=', 'recalled')->get() as $lot) {
                $add('Animal lot', $lot->code, $lot->speciesLabel().' · '.$lot->animal_count.' animals', $lot->expiry_date?->toDateString(), LotResource::getUrl('edit', ['record' => $lot->id]));
            }

            foreach (CutBatch::query()->whereNotNull('expiry_date')->with('lot')->get() as $cut) {
                $add('Cut batch', $cut->code, ($cut->lot?->code ?? '—').' · '.$cut->cutTypeLabel(), $cut->expiry_date?->toDateString(), CutBatchResource::getUrl('edit', ['record' => $cut->id]));
            }

            foreach (ManufacturingBatch::query()->whereNotNull('expiry_date')->with('product')->get() as $mfg) {
                $add('Mfg batch', $mfg->code, $mfg->product?->name ?? '—', $mfg->expiry_date?->toDateString(), ManufacturingBatchResource::getUrl('edit', ['record' => $mfg->id]));
            }

            usort($batchRows, fn ($a, $b) => $a['expiry'] <=> $b['expiry']);
            $this->batchRows = $batchRows;
        }
    }
}
