<?php

namespace App\Filament\Pages;

use App\Filament\Resources\CutBatchResource;
use App\Filament\Resources\LotResource;
use App\Filament\Resources\ManufacturingBatchResource;
use App\Models\CutBatch;
use App\Models\Lot;
use App\Models\ManufacturingBatch;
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

    public function getTitle(): string
    {
        return 'Expiry Tracker';
    }

    public array $stockRows = [];

    public array $batchRows = [];

    public array $summary = ['expired' => 0, 'd3' => 0, 'd7' => 0];

    public bool $locked = false;

    public string $scopeLabel = '';

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['admin', 'plant-manager', 'shop-manager']) ?? false;
    }

    /**
     * Cached per request so the badge, colour, and tooltip share one count.
     *
     * @var array{total: int, expired: int, today: int, soon: int}|null
     */
    protected static ?array $expiryAlertSummary = null;

    public static function getNavigationBadge(): ?string
    {
        $count = static::expiryAlertSummary()['total'];

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        $summary = static::expiryAlertSummary();

        return ($summary['expired'] > 0 || $summary['today'] > 0) ? 'danger' : 'warning';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        $summary = static::expiryAlertSummary();

        if ($summary['total'] === 0) {
            return null;
        }

        $parts = [];

        if ($summary['expired'] > 0) {
            $parts[] = $summary['expired'].' expired';
        }

        if ($summary['today'] > 0) {
            $parts[] = $summary['today'].' expiring today';
        }

        if ($summary['soon'] > 0) {
            $parts[] = $summary['soon'].' expiring in the next 3 days';
        }

        return 'Urgent expiry alerts: '.implode(', ', $parts).'.';
    }

    /**
     * @return array{total: int, expired: int, today: int, soon: int}
     */
    protected static function expiryAlertSummary(): array
    {
        if (static::$expiryAlertSummary !== null) {
            return static::$expiryAlertSummary;
        }

        $summary = ['total' => 0, 'expired' => 0, 'today' => 0, 'soon' => 0];

        foreach (InventoryService::expiringLayers(3, static::stockScopes()) as $row) {
            $summary['total']++;

            if ($row['days'] < 0) {
                $summary['expired']++;
            } elseif ($row['days'] === 0) {
                $summary['today']++;
            } else {
                $summary['soon']++;
            }
        }

        return static::$expiryAlertSummary = $summary;
    }

    /**
     * Stock scopes visible to the signed-in user (managers see only their shop).
     *
     * @return array<int, array{id: int|null, name: string}>
     */
    protected static function stockScopes(): array
    {
        if (! StoreScope::isLocked()) {
            return InventoryService::allStockScopes();
        }

        $shop = Store::find(StoreScope::lockedStoreId());

        return $shop ? [['id' => $shop->id, 'name' => $shop->name]] : [];
    }

    public function mount(): void
    {
        $this->locked = StoreScope::isLocked();

        $scopes = static::stockScopes();
        $this->scopeLabel = $this->locked
            ? ($scopes[0]['name'] ?? 'My shop')
            : 'All shops & plant';

        $today = now()->startOfDay();
        $rows = [];
        $summary = ['expired' => 0, 'd3' => 0, 'd7' => 0];

        foreach (InventoryService::expiringLayers(30, $scopes) as $layer) {
            $days = $layer['days'];

            $rows[] = [
                'location' => $layer['location'],
                'product' => $layer['product'],
                'batch' => $layer['batch'],
                'remaining' => $layer['remaining'],
                'unit' => $layer['unit'],
                'expiry' => $layer['expiry'],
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
