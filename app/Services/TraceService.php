<?php

namespace App\Services;

use App\Models\CutBatch;
use App\Models\Distribution;
use App\Models\Lot;
use App\Models\ManufacturingBatch;
use App\Models\Order;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class TraceService
{
    /**
     * Resolve any traceable identifier to a structured trace result.
     */
    public function resolve(string $query): ?array
    {
        $query = trim($query);

        if ($query === '') {
            return null;
        }

        if ($lot = Lot::where('code', $query)->first()) {
            return $this->traceLot($lot);
        }

        if ($cut = CutBatch::where('code', $query)->first()) {
            return $this->traceCutBatch($cut);
        }

        if ($mfg = ManufacturingBatch::where('code', $query)->first()) {
            return $this->traceManufacturingBatch($mfg);
        }

        if ($order = Order::where('order_number', $query)->first()) {
            return $this->traceOrder($order);
        }

        if ($product = Product::where('sku', $query)->orWhere('name', $query)->first()) {
            return $this->traceProduct($product);
        }

        return null;
    }

    public function traceLot(Lot $lot): array
    {
        $cutBatches = $lot->cutBatches()->orderBy('cut_at')->get();
        $cutIds = $cutBatches->pluck('id')->all();
        $mfgIds = $this->manufacturingIdsForCuts($cutIds);
        $manufacturingBatches = $mfgIds === []
            ? collect()
            : ManufacturingBatch::with('product')->whereIn('id', $mfgIds)->get();

        return [
            'found' => true,
            'type' => 'Animal Lot',
            'code' => $lot->code,
            'model' => $lot,
            'upstream' => $this->lotOriginRows($lot),
            'processing' => [
                'cut_batches' => $cutBatches,
                'manufacturing_batches' => $manufacturingBatches,
            ],
            'downstream' => $this->downstream($lot->id, $cutIds, $mfgIds),
        ];
    }

    public function traceCutBatch(CutBatch $cut): array
    {
        $mfgIds = $this->manufacturingIdsForCuts([$cut->id]);

        return [
            'found' => true,
            'type' => 'Cut Batch',
            'code' => $cut->code,
            'model' => $cut,
            'upstream' => array_merge(
                $cut->lot
                    ? [['label' => 'Animal Lot', 'name' => $cut->lot->code, 'code' => $cut->lot->code]]
                    : [],
                $cut->lot ? $this->lotOriginRows($cut->lot) : [],
            ),
            'processing' => [
                'cut_batches' => collect([$cut]),
                'manufacturing_batches' => $mfgIds === []
                    ? collect()
                    : ManufacturingBatch::with('product')->whereIn('id', $mfgIds)->get(),
            ],
            'downstream' => $this->downstream($cut->lot_id, [$cut->id], $mfgIds),
        ];
    }

    public function traceManufacturingBatch(ManufacturingBatch $mfg): array
    {
        $cuts = $mfg->cutBatches()->orderBy('cut_at')->get();
        $lots = Lot::whereIn('id', $cuts->pluck('lot_id')->unique()->all())->get();

        return [
            'found' => true,
            'type' => 'Manufacturing Batch',
            'code' => $mfg->code,
            'model' => $mfg,
            'upstream' => $this->upstreamFromLots($lots),
            'processing' => [
                'cut_batches' => $cuts,
                'manufacturing_batches' => collect([$mfg]),
            ],
            'downstream' => $this->downstream(
                null,
                $cuts->pluck('id')->all(),
                [$mfg->id]
            ),
        ];
    }

    public function traceProduct(Product $product): array
    {
        $mfgs = $product->manufacturingBatches()->with('product')->get();
        $cutIds = DB::table('manufacturing_batch_cut_batch')
            ->whereIn('manufacturing_batch_id', $mfgs->pluck('id')->all())
            ->pluck('cut_batch_id')->all();
        $lots = $cutIds === []
            ? collect()
            : Lot::whereIn('id', CutBatch::whereIn('id', $cutIds)->pluck('lot_id')->all())->get();

        return [
            'found' => true,
            'type' => 'Product',
            'code' => $product->sku,
            'model' => $product,
            'upstream' => $this->upstreamFromLots($lots),
            'processing' => [
                'cut_batches' => $cutIds === [] ? collect() : CutBatch::whereIn('id', $cutIds)->get(),
                'manufacturing_batches' => $mfgs,
            ],
            'downstream' => $this->downstream(
                null,
                $cutIds,
                $mfgs->pluck('id')->all(),
                $product->id
            ),
        ];
    }

    public function traceOrder(Order $order): array
    {
        return [
            'found' => true,
            'type' => 'Order',
            'code' => $order->order_number,
            'model' => $order,
            'upstream' => [],
            'processing' => [
                'cut_batches' => collect(),
                'manufacturing_batches' => collect(),
            ],
            'downstream' => [
                'distributions' => collect(),
                'orders' => collect([$order]),
                'stock' => collect(),
            ],
            'items' => $order->items()->with(['product', 'lot', 'cutBatch.lot', 'manufacturingBatch.product'])->get(),
        ];
    }

    protected function manufacturingIdsForCuts(array $cutIds): array
    {
        if ($cutIds === []) {
            return [];
        }

        return DB::table('manufacturing_batch_cut_batch')
            ->whereIn('cut_batch_id', $cutIds)
            ->pluck('manufacturing_batch_id')
            ->unique()
            ->all();
    }

    protected function upstreamFromLots($lots): array
    {
        $rows = [];
        foreach ($lots as $lot) {
            $rows[] = ['label' => 'Animal Lot', 'name' => $lot->code, 'code' => $lot->code];
            $rows[] = ['label' => 'Species', 'name' => $lot->speciesLabel(), 'code' => null];
            $rows[] = ['label' => 'Origin', 'name' => 'Own plant (in-house livestock)', 'code' => null];
        }

        return $rows;
    }

    /**
     * Origin rows for an animal lot. The company is its own supplier — animals
     * come from its own plant / livestock, so there is no supplier record.
     */
    protected function lotOriginRows(Lot $lot): array
    {
        return [
            ['label' => 'Origin', 'name' => 'Own plant (in-house livestock)', 'code' => null],
            ['label' => 'Species', 'name' => $lot->speciesLabel(), 'code' => null],
            ['label' => 'Animals received', 'name' => $lot->animal_count.' animal(s) · '.$lot->remainingAnimals().' live', 'code' => null],
        ];
    }

    /**
     * Find every downstream distribution, order and stock movement that
     * carries the given lineage (lot / cut batches / manufacturing batches).
     */
    protected function downstream(?int $lotId, array $cutIds, array $mfgIds, ?int $productId = null): array
    {
        $lineage = function ($q) use ($lotId, $cutIds, $mfgIds, $productId) {
            $q->where(function ($qq) use ($lotId, $cutIds, $mfgIds, $productId) {
                if ($productId !== null) {
                    $qq->where('product_id', $productId);
                }
                if ($lotId !== null) {
                    $qq->orWhere('lot_id', $lotId);
                }
                if ($cutIds !== []) {
                    $qq->orWhereIn('cut_batch_id', $cutIds);
                }
                if ($mfgIds !== []) {
                    $qq->orWhereIn('manufacturing_batch_id', $mfgIds);
                }
            });
        };

        $distributions = Distribution::with(['toStore'])
            ->whereHas('items', $lineage)
            ->orderBy('dispatched_at')
            ->get();

        $orders = Order::with(['store', 'customer'])
            ->whereHas('items', $lineage)
            ->orderBy('ordered_at')
            ->get();

        $stock = StockMovement::with(['store', 'product'])
            ->where($lineage)
            ->orderBy('occurred_at')
            ->get();

        return [
            'distributions' => $distributions,
            'orders' => $orders,
            'stock' => $stock,
        ];
    }
}
