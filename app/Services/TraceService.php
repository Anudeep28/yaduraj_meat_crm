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
            'downstream' => $this->downstream([$lot->id], $cutIds, $mfgIds),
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
            'downstream' => $this->downstream($cut->lot_id ? [$cut->lot_id] : [], [$cut->id], $mfgIds),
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
                $lots->pluck('id')->all(),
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
                [],
                $cutIds,
                $mfgs->pluck('id')->all(),
                $product->id
            ),
        ];
    }

    public function traceOrder(Order $order): array
    {
        $items = $order->items()->with(['product', 'lot', 'cutBatch.lot', 'manufacturingBatch.product'])->get();

        $lotIds = $items->pluck('lot_id')->filter()->unique()->values()->all();
        $cutIds = $items->pluck('cut_batch_id')->filter()->unique()->values()->all();
        $mfgIds = $items->pluck('manufacturing_batch_id')->filter()->unique()->values()->all();

        // Walk one step upstream from every link on the order lines:
        //   manufacturing batch → the cut batches it consumed
        //   animal lot          → the cut batches cut from it
        //   cut batch           → the manufacturing batches that used it
        // This makes an order trace show the processing and origin behind what
        // was sold, instead of an empty upstream / processing section.
        if ($mfgIds !== []) {
            $cutIds = array_merge($cutIds, DB::table('manufacturing_batch_cut_batch')
                ->whereIn('manufacturing_batch_id', $mfgIds)
                ->pluck('cut_batch_id')
                ->all());
        }

        if ($lotIds !== []) {
            $cutIds = array_merge($cutIds, CutBatch::whereIn('lot_id', $lotIds)->pluck('id')->all());
        }

        $cutIds = array_values(array_unique(array_map('intval', $cutIds)));

        if ($cutIds !== []) {
            $mfgIds = array_merge($mfgIds, $this->manufacturingIdsForCuts($cutIds));
            $lotIds = array_merge($lotIds, CutBatch::whereIn('id', $cutIds)->whereNotNull('lot_id')->pluck('lot_id')->all());
        }

        $lotIds = array_values(array_unique(array_map('intval', $lotIds)));
        $mfgIds = array_values(array_unique(array_map('intval', $mfgIds)));

        $lots = $lotIds === [] ? collect() : Lot::whereIn('id', $lotIds)->orderBy('code')->get();
        $cutBatches = $cutIds === [] ? collect() : CutBatch::with('lot')->whereIn('id', $cutIds)->orderBy('cut_at')->get();
        $manufacturingBatches = $mfgIds === [] ? collect() : ManufacturingBatch::with('product')->whereIn('id', $mfgIds)->get();

        return [
            'found' => true,
            'type' => 'Order',
            'code' => $order->order_number,
            'model' => $order,
            'upstream' => $this->upstreamFromLots($lots),
            'processing' => [
                'cut_batches' => $cutBatches,
                'manufacturing_batches' => $manufacturingBatches,
            ],
            'downstream' => [
                'distributions' => collect(),
                'orders' => collect([$order]),
                'stock' => collect(),
            ],
            'items' => $items,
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
    protected function downstream(array $lotIds, array $cutIds, array $mfgIds, ?int $productId = null): array
    {
        $lotIds = array_values(array_unique(array_map('intval', $lotIds)));

        $lineage = function ($q) use ($lotIds, $cutIds, $mfgIds, $productId) {
            $q->where(function ($qq) use ($lotIds, $cutIds, $mfgIds, $productId) {
                if ($productId !== null) {
                    $qq->where('product_id', $productId);
                }
                if ($lotIds !== []) {
                    $qq->orWhereIn('lot_id', $lotIds);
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
