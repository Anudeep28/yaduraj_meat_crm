<?php

namespace App\Services;

use App\Models\DailySale;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Store;
use App\Models\StoreReorderLevel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class InventoryService
{
    /**
     * Current balance (in minus out, plus signed adjustments) for a product
     * at a given store. A null $storeId means the plant/warehouse.
     */
    public static function balance(?int $storeId, int $productId): float
    {
        return (float) StockMovement::query()
            ->where('product_id', $productId)
            ->when($storeId !== null, fn ($q) => $q->where('store_id', $storeId), fn ($q) => $q->whereNull('store_id'))
            ->selectRaw("COALESCE(SUM(CASE WHEN type = 'out' THEN -quantity ELSE quantity END), 0) AS balance")
            ->value('balance');
    }

    public static function recordIn(
        ?int $storeId,
        int $productId,
        float $quantity,
        string $unit = 'kg',
        ?Model $reference = null,
        ?int $lotId = null,
        ?int $cutBatchId = null,
        ?int $manufacturingBatchId = null,
        ?string $expiryDate = null,
    ): StockMovement {
        return self::record('in', $storeId, $productId, $quantity, $unit, $reference, $lotId, $cutBatchId, $manufacturingBatchId, $expiryDate);
    }

    public static function recordOut(
        ?int $storeId,
        int $productId,
        float $quantity,
        string $unit = 'kg',
        ?Model $reference = null,
        ?int $lotId = null,
        ?int $cutBatchId = null,
        ?int $manufacturingBatchId = null,
        ?string $expiryDate = null,
    ): StockMovement {
        return self::record('out', $storeId, $productId, $quantity, $unit, $reference, $lotId, $cutBatchId, $manufacturingBatchId, $expiryDate);
    }

    public static function recordAdjust(
        ?int $storeId,
        int $productId,
        float $quantity,
        string $unit = 'kg',
        ?Model $reference = null,
        ?string $expiryDate = null,
    ): StockMovement {
        return self::record('adjust', $storeId, $productId, $quantity, $unit, $reference, null, null, null, $expiryDate);
    }

    protected static function record(
        string $type,
        ?int $storeId,
        int $productId,
        float $quantity,
        string $unit,
        ?Model $reference,
        ?int $lotId,
        ?int $cutBatchId,
        ?int $manufacturingBatchId,
        ?string $expiryDate,
    ): StockMovement {
        return StockMovement::create([
            'store_id' => $storeId,
            'product_id' => $productId,
            'lot_id' => $lotId,
            'cut_batch_id' => $cutBatchId,
            'manufacturing_batch_id' => $manufacturingBatchId,
            'type' => $type,
            'quantity' => $quantity,
            'unit' => $unit,
            'reference_type' => $reference ? $reference::class : null,
            'reference_id' => $reference?->getKey(),
            'occurred_at' => now(),
            'expiry_date' => $expiryDate,
            'created_by' => auth()->id(),
        ]);
    }

    /**
     * Stock layers for a product at a store (or plant): inbound movements with
     * their remaining quantity. Outbound quantity is consumed earliest-expiry
     * first (oldest stock is assumed to be used/sold first).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function stockLayers(?int $storeId, int $productId): array
    {
        $movements = StockMovement::query()
            ->with(['manufacturingBatch', 'cutBatch', 'lot'])
            ->where('product_id', $productId)
            ->when($storeId !== null, fn ($q) => $q->where('store_id', $storeId), fn ($q) => $q->whereNull('store_id'))
            ->orderBy('occurred_at')
            ->orderBy('id')
            ->get();

        return static::layersFromMovements($movements);
    }

    /**
     * Build FEFO stock layers from a chronologically ordered set of movements.
     *
     * @param  Collection<int, StockMovement>  $movements
     * @return array<int, array<string, mixed>>
     */
    protected static function layersFromMovements(Collection $movements): array
    {
        $outbound = 0.0;
        $layers = [];

        foreach ($movements as $movement) {
            $quantity = (float) $movement->quantity;

            if (in_array($movement->type, ['in', 'adjust'], true) && $quantity > 0) {
                $expiry = $movement->expiry_date?->toDateString()
                    ?? $movement->manufacturingBatch?->expiry_date?->toDateString()
                    ?? $movement->cutBatch?->expiry_date?->toDateString()
                    ?? $movement->lot?->expiry_date?->toDateString();

                $layers[] = [
                    'movement_id' => $movement->id,
                    'code' => $movement->manufacturingBatch?->code
                        ?? $movement->cutBatch?->code
                        ?? $movement->lot?->code,
                    'quantity' => $quantity,
                    'remaining' => $quantity,
                    'expiry_date' => $expiry,
                    'occurred_at' => (string) $movement->occurred_at,
                    'lot_id' => $movement->lot_id,
                    'cut_batch_id' => $movement->cut_batch_id,
                    'manufacturing_batch_id' => $movement->manufacturing_batch_id,
                ];
            } elseif ($movement->type === 'out' || ($movement->type === 'adjust' && $quantity < 0)) {
                $outbound += abs($quantity);
            }
        }

        usort($layers, function ($a, $b) {
            return [
                $a['expiry_date'] ?? '9999-12-31',
                $a['occurred_at'],
                $a['movement_id'],
            ] <=> [
                $b['expiry_date'] ?? '9999-12-31',
                $b['occurred_at'],
                $b['movement_id'],
            ];
        });

        $toConsume = $outbound;

        foreach ($layers as &$layer) {
            if ($toConsume <= 0) {
                break;
            }

            $take = min($layer['remaining'], $toConsume);
            $layer['remaining'] = round($layer['remaining'] - $take, 3);
            $toConsume -= $take;
        }
        unset($layer);

        return $layers;
    }

    /**
     * Earliest expiry date among the remaining stock layers (null if unknown).
     */
    public static function nearestExpiry(?int $storeId, int $productId): ?string
    {
        foreach (self::stockLayers($storeId, $productId) as $layer) {
            if ($layer['remaining'] > 0.0005 && $layer['expiry_date']) {
                return $layer['expiry_date'];
            }
        }

        return null;
    }

    /**
     * Remaining stock layers expiring within $days days (including expired)
     * across the given scopes (defaults to all shops and the plant), sorted by
     * expiry date.
     *
     * @param  array<int, array{id: int|null, name: string}>|null  $scopes
     * @return array<int, array<string, mixed>>
     */
    public static function expiringLayers(int $days = 7, ?array $scopes = null): array
    {
        $scopes ??= static::allStockScopes();

        if ($scopes === []) {
            return [];
        }

        $products = Product::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'unit'])
            ->keyBy('id');

        if ($products->isEmpty()) {
            return [];
        }

        $scopeIds = collect($scopes)->pluck('id');
        $storeIds = $scopeIds->filter(fn ($id) => $id !== null)->values()->all();
        $includePlant = $scopeIds->contains(fn ($id) => $id === null);

        $movements = StockMovement::query()
            ->with(['manufacturingBatch', 'cutBatch', 'lot'])
            ->whereIn('product_id', $products->keys()->all())
            ->where(function ($query) use ($storeIds, $includePlant) {
                if ($includePlant) {
                    $query->whereNull('store_id');
                }

                if ($storeIds !== []) {
                    $includePlant
                        ? $query->orWhereIn('store_id', $storeIds)
                        : $query->whereIn('store_id', $storeIds);
                }
            })
            ->orderBy('occurred_at')
            ->orderBy('id')
            ->get();

        $today = now()->startOfDay();
        $cutoff = $today->copy()->addDays($days)->toDateString();
        $scopeNames = [];

        foreach ($scopes as $scope) {
            $scopeNames[$scope['id'] === null ? 'plant' : (string) $scope['id']] = $scope['name'];
        }

        $grouped = $movements->groupBy(
            fn (StockMovement $movement): string => ($movement->store_id === null ? 'plant' : (string) $movement->store_id).'|'.$movement->product_id
        );

        $rows = [];

        foreach ($grouped as $key => $group) {
            [$scopeKey, $productId] = explode('|', (string) $key, 2);
            $product = $products->get((int) $productId);
            $scopeName = $scopeNames[$scopeKey] ?? null;

            if (! $product || $scopeName === null) {
                continue;
            }

            foreach (static::layersFromMovements($group) as $layer) {
                if ($layer['remaining'] <= 0.0005 || ! $layer['expiry_date'] || $layer['expiry_date'] > $cutoff) {
                    continue;
                }

                $rows[] = [
                    'location' => $scopeName,
                    'product' => $product->name,
                    'batch' => $layer['code'] ?? '—',
                    'remaining' => $layer['remaining'],
                    'unit' => $product->unit,
                    'expiry' => $layer['expiry_date'],
                    'days' => (int) $today->diffInDays(Carbon::parse($layer['expiry_date']), false),
                ];
            }
        }

        usort($rows, fn ($a, $b) => [$a['expiry'], $a['location'], $a['product']] <=> [$b['expiry'], $b['location'], $b['product']]);

        return $rows;
    }

    /**
     * Default stock scopes: every shop, then the plant / warehouse.
     *
     * @return array<int, array{id: int|null, name: string}>
     */
    public static function allStockScopes(): array
    {
        $scopes = [];

        foreach (Store::shops()->orderBy('name')->get() as $shop) {
            $scopes[] = ['id' => $shop->id, 'name' => $shop->name];
        }

        $scopes[] = ['id' => null, 'name' => 'Plant / Warehouse'];

        return $scopes;
    }

    /**
     * Human hint for the sale form: which stock layers to sell first (oldest expiry).
     */
    public static function fefoHint(?int $storeId, int $productId): ?string
    {
        $layers = collect(self::stockLayers($storeId, $productId))
            ->filter(fn ($layer) => $layer['remaining'] > 0.0005 && $layer['expiry_date'])
            ->sortBy('expiry_date')
            ->take(3)
            ->values();

        if ($layers->isEmpty()) {
            return null;
        }

        $today = now()->startOfDay();

        $parts = $layers->map(function ($layer) use ($today) {
            $days = (int) $today->diffInDays(Carbon::parse($layer['expiry_date']), false);
            $when = $days < 0 ? 'expired' : ($days === 0 ? 'today' : $days.'d');

            return ($layer['code'] ?? 'Stock').' — '.number_format($layer['remaining'], 3).' kg · exp '.Carbon::parse($layer['expiry_date'])->format('d M Y').' ('.$when.')';
        })->implode('  ·  ');

        return 'FEFO — sell oldest first: '.$parts;
    }

    /**
     * FEFO allocation of each outbound movement (sales, orders, etc.) to stock
     * layers, oldest expiry first. Returns [outMovementId => allocation].
     *
     * @return array<int, array<string, mixed>>
     */
    public static function outAllocations(?int $storeId, int $productId): array
    {
        $movements = StockMovement::query()
            ->with(['manufacturingBatch', 'cutBatch', 'lot'])
            ->where('product_id', $productId)
            ->when($storeId !== null, fn ($q) => $q->where('store_id', $storeId), fn ($q) => $q->whereNull('store_id'))
            ->orderBy('occurred_at')
            ->orderBy('id')
            ->get();

        $layers = [];
        $outs = [];

        foreach ($movements as $movement) {
            $quantity = (float) $movement->quantity;

            if (in_array($movement->type, ['in', 'adjust'], true) && $quantity > 0) {
                $layers[] = [
                    'code' => $movement->manufacturingBatch?->code ?? $movement->cutBatch?->code ?? $movement->lot?->code ?? 'Stock',
                    'expiry' => $movement->expiry_date?->toDateString()
                        ?? $movement->manufacturingBatch?->expiry_date?->toDateString()
                        ?? $movement->cutBatch?->expiry_date?->toDateString()
                        ?? $movement->lot?->expiry_date?->toDateString(),
                    'remaining' => $quantity,
                    'order' => count($layers),
                ];
            } elseif ($movement->type === 'out' || ($movement->type === 'adjust' && $quantity < 0)) {
                $outs[] = ['id' => $movement->id, 'quantity' => abs($quantity)];
            }
        }

        usort($layers, fn ($a, $b) => [$a['expiry'] ?? '9999-12-31', $a['order']] <=> [$b['expiry'] ?? '9999-12-31', $b['order']]);

        $allocations = [];

        foreach ($outs as $out) {
            $needed = $out['quantity'];
            $parts = [];

            foreach ($layers as &$layer) {
                if ($needed <= 0.0005) {
                    break;
                }

                if ($layer['remaining'] <= 0.0005) {
                    continue;
                }

                $take = min($layer['remaining'], $needed);
                $layer['remaining'] = round($layer['remaining'] - $take, 3);
                $needed -= $take;

                $parts[] = [
                    'code' => $layer['code'],
                    'expiry' => $layer['expiry'],
                    'quantity' => round($take, 3),
                ];
            }
            unset($layer);

            $codes = array_values(array_unique(array_column($parts, 'code')));
            $expiries = array_values(array_filter(array_column($parts, 'expiry')));
            sort($expiries);

            $allocations[$out['id']] = [
                'parts' => $parts,
                'label' => $codes === [] ? '—' : (count($codes) === 1 ? $codes[0] : 'Mixed ('.implode(', ', $codes).')'),
                'expiry' => $expiries[0] ?? null,
                'unallocated' => round($needed, 3),
            ];
        }

        return $allocations;
    }

    /**
     * Batch/lot allocation for a DailySale, read directly from its split
     * outbound stock movements (oldest expiry first).
     */
    public static function allocationForSale(DailySale $sale): ?array
    {
        $movements = StockMovement::query()
            ->with(['manufacturingBatch', 'cutBatch', 'lot'])
            ->where('reference_type', DailySale::class)
            ->where('reference_id', $sale->id)
            ->where('type', 'out')
            ->orderBy('expiry_date')
            ->orderBy('id')
            ->get();

        if ($movements->isEmpty()) {
            return null;
        }

        $parts = [];
        $unallocated = 0.0;

        foreach ($movements as $movement) {
            $batchLinked = $movement->lot_id || $movement->cut_batch_id || $movement->manufacturing_batch_id;

            if (! $batchLinked && ! $movement->expiry_date) {
                $unallocated += (float) $movement->quantity;

                continue;
            }

            $parts[] = [
                'code' => $movement->manufacturingBatch?->code ?? $movement->cutBatch?->code ?? $movement->lot?->code ?? 'Stock',
                'expiry' => $movement->expiry_date?->toDateString(),
                'quantity' => (float) $movement->quantity,
            ];
        }

        $codes = array_values(array_unique(array_column($parts, 'code')));
        $expiries = array_values(array_filter(array_column($parts, 'expiry')));
        sort($expiries);

        return [
            'parts' => $parts,
            'label' => $codes === [] ? '—' : (count($codes) === 1 ? $codes[0] : 'Mixed ('.implode(', ', $codes).')'),
            'expiry' => $expiries[0] ?? null,
            'unallocated' => round($unallocated, 3),
        ];
    }

    /**
     * Rebuild a shop+product's daily-sale stock ledger, splitting each sale
     * across stock layers (oldest expiry first) so every out movement points at
     * the batch/lot it consumed and per-batch remaining is tracked directly.
     */
    public static function syncDailySaleMovements(int $storeId, int $productId): void
    {
        $sales = DailySale::query()
            ->where('store_id', $storeId)
            ->where('product_id', $productId)
            ->orderBy('sale_date')
            ->orderBy('id')
            ->get();

        StockMovement::query()
            ->where('reference_type', DailySale::class)
            ->where('store_id', $storeId)
            ->where('product_id', $productId)
            ->where('type', 'out')
            ->delete();

        // Remaining layers after all non-sale outbound movements (orders,
        // adjustments, etc.) have been consumed oldest-expiry first.
        $layers = array_values(array_filter(
            self::stockLayers($storeId, $productId),
            fn ($layer) => $layer['remaining'] > 0.0005
        ));

        foreach ($sales as $sale) {
            $needed = (float) $sale->quantity_kg;

            foreach ($layers as &$layer) {
                if ($needed <= 0.0005) {
                    break;
                }

                if ($layer['remaining'] <= 0.0005) {
                    continue;
                }

                $take = round(min($layer['remaining'], $needed), 3);

                if ($take <= 0.0005) {
                    continue;
                }

                $layer['remaining'] = round($layer['remaining'] - $take, 3);
                $needed = round($needed - $take, 3);

                StockMovement::create([
                    'store_id' => $storeId,
                    'product_id' => $productId,
                    'lot_id' => $layer['lot_id'] ?? null,
                    'cut_batch_id' => $layer['cut_batch_id'] ?? null,
                    'manufacturing_batch_id' => $layer['manufacturing_batch_id'] ?? null,
                    'type' => 'out',
                    'quantity' => $take,
                    'unit' => 'kg',
                    'reference_type' => DailySale::class,
                    'reference_id' => $sale->id,
                    'occurred_at' => $sale->sale_date,
                    'expiry_date' => $layer['expiry_date'] ?? null,
                    'created_by' => $sale->created_by,
                ]);
            }
            unset($layer);

            // Sale larger than known stock layers: keep the unallocated balance
            // as a plain out movement so stock totals stay correct.
            if ($needed > 0.0005) {
                StockMovement::create([
                    'store_id' => $storeId,
                    'product_id' => $productId,
                    'type' => 'out',
                    'quantity' => round($needed, 3),
                    'unit' => 'kg',
                    'reference_type' => DailySale::class,
                    'reference_id' => $sale->id,
                    'occurred_at' => $sale->sale_date,
                    'created_by' => $sale->created_by,
                ]);
            }
        }
    }

    /**
     * Remaining stock per batch/lot for a product at a store (oldest-expiry layers).
     *
     * @return array<string, float>
     */
    public static function batchRemaining(?int $storeId, int $productId): array
    {
        $grouped = [];

        foreach (self::stockLayers($storeId, $productId) as $layer) {
            if ($layer['remaining'] <= 0.0005) {
                continue;
            }

            $code = $layer['code'] ?? 'Stock';
            $grouped[$code] = round(($grouped[$code] ?? 0) + $layer['remaining'], 3);
        }

        return $grouped;
    }

    /**
     * Suggested expiry discount for the oldest-expiring stock layer at a shop.
     * Returns null when the nearest expiry is more than 7 days away or unknown.
     */
    public static function expiryDiscount(?int $storeId, int $productId): ?array
    {
        $layer = collect(self::stockLayers($storeId, $productId))
            ->filter(fn ($layer) => $layer['remaining'] > 0.0005 && $layer['expiry_date'])
            ->sortBy('expiry_date')
            ->first();

        if (! $layer) {
            return null;
        }

        $days = (int) now()->startOfDay()->diffInDays(Carbon::parse($layer['expiry_date']), false);

        if ($days > 7) {
            return null;
        }

        $discountPct = $days <= 1 ? 30 : ($days <= 3 ? 20 : ($days <= 5 ? 15 : 10));
        $listRate = (float) (Product::find($productId)?->default_price ?? 0);
        $suggestedRate = $listRate > 0 ? round($listRate * (1 - $discountPct / 100), 2) : 0.0;

        return [
            'batch' => $layer['code'] ?? 'Stock',
            'remaining' => (float) $layer['remaining'],
            'expiry' => $layer['expiry_date'],
            'expiry_label' => Carbon::parse($layer['expiry_date'])->format('d M Y'),
            'days' => $days,
            'discount_pct' => $discountPct,
            'list_rate' => $listRate,
            'suggested_rate' => $suggestedRate,
        ];
    }

    /**
     * Build per-shop (or plant) product stock rows with reorder status.
     *
     * $scope: 'all' (all shops), 'plant' (plant/warehouse), or a numeric shop id.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function stockRows(string $scope = 'all', bool $onlyLow = false): array
    {
        $products = Product::query()->where('is_active', true)->orderBy('name')->get();
        $shops = Store::shops()->orderBy('name')->get();

        // Per-shop reorder overrides: "store_id|product_id" => level.
        $reorderOverrides = StoreReorderLevel::query()
            ->get()
            ->mapWithKeys(fn ($row) => [$row->store_id.'|'.$row->product_id => (float) $row->reorder_level]);

        $balances = StockMovement::query()
            ->selectRaw("store_id, product_id, SUM(CASE WHEN type = 'out' THEN -quantity ELSE quantity END) AS balance")
            ->groupBy('store_id', 'product_id')
            ->get()
            ->keyBy(fn ($row) => ($row->store_id === null ? 'plant' : (string) $row->store_id).'|'.$row->product_id);

        $scopes = [];

        if ($scope === 'plant') {
            $scopes[] = ['key' => 'plant', 'id' => null, 'name' => 'Plant / Warehouse'];
        } elseif ($scope !== 'all' && is_numeric($scope)) {
            $store = $shops->firstWhere('id', (int) $scope);

            if ($store) {
                $scopes[] = ['key' => (string) $store->id, 'id' => $store->id, 'name' => $store->name];
            }
        } else {
            foreach ($shops as $shop) {
                $scopes[] = ['key' => (string) $shop->id, 'id' => $shop->id, 'name' => $shop->name];
            }
        }

        $rows = [];

        foreach ($scopes as $scopeRow) {
            foreach ($products as $product) {
                $balance = (float) ($balances[$scopeRow['key'].'|'.$product->id]->balance ?? 0);
                $reorder = $reorderOverrides[$scopeRow['key'].'|'.$product->id] ?? (float) $product->reorder_level;
                $nearestExpiry = self::nearestExpiry($scopeRow['id'], $product->id);
                $daysToExpiry = $nearestExpiry ? (int) now()->startOfDay()->diffInDays(Carbon::parse($nearestExpiry), false) : null;

                $status = 'ok';

                if ($reorder > 0) {
                    if ($balance <= 0) {
                        $status = 'out';
                    } elseif ($balance < $reorder) {
                        $status = 'low';
                    }
                }

                if ($onlyLow && ! in_array($status, ['low', 'out'], true)) {
                    continue;
                }

                $rows[] = [
                    'store_key' => $scopeRow['key'],
                    'store_id' => $scopeRow['id'],
                    'store' => $scopeRow['name'],
                    'product_id' => $product->id,
                    'product' => $product->name,
                    'sku' => $product->sku,
                    'unit' => $product->unit,
                    'balance' => round($balance, 3),
                    'reorder_level' => round($reorder, 3),
                    'status' => $status,
                    'restock_qty' => $reorder > 0 ? round(max(0.0, $reorder - $balance), 3) : 0.0,
                    'nearest_expiry' => $nearestExpiry,
                    'days_to_expiry' => $daysToExpiry,
                ];
            }
        }

        $order = ['out' => 0, 'low' => 1, 'ok' => 2];

        usort($rows, function ($a, $b) use ($order) {
            return [$order[$a['status']], $a['store'], $a['product']]
                <=> [$order[$b['status']], $b['store'], $b['product']];
        });

        return $rows;
    }
}
