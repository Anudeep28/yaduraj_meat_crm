<?php

namespace App\Http\Controllers;

use App\Models\DailySale;
use App\Models\Product;
use App\Models\SalesTarget;
use App\Models\StockAdjustment;
use App\Models\Store;
use App\Services\InventoryService;
use App\Support\StoreScope;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function sales(Request $request): StreamedResponse|RedirectResponse
    {
        if (! auth()->check()) {
            return redirect('/admin/login');
        }

        $from = (string) ($request->query('from') ?: now()->startOfMonth()->toDateString());
        $to = (string) ($request->query('to') ?: now()->toDateString());
        $storeId = $request->filled('store_id') ? (int) $request->query('store_id') : null;

        if ($locked = StoreScope::lockedStoreId()) {
            $storeId = $locked;
        }

        $query = DailySale::query()
            ->with(['store', 'product', 'creator'])
            ->whereDate('sale_date', '>=', $from)
            ->whereDate('sale_date', '<=', $to)
            ->when($storeId, fn ($q) => $q->where('store_id', $storeId))
            ->orderBy('sale_date')
            ->orderBy('store_id')
            ->orderBy('id');

        return $this->csv(
            'daily-sales-'.$from.'-to-'.$to.'.csv',
            ['Date', 'Shop', 'Product', 'SKU', 'Batch (FEFO)', 'Expiry', 'Quantity (kg)', 'Rate (INR/kg)', 'Amount (INR)', 'Payment', 'Customer', 'Recorded by'],
            $this->saleRows($query->cursor())
        );
    }

    public function register(Request $request): StreamedResponse|RedirectResponse
    {
        if (! auth()->check()) {
            return redirect('/admin/login');
        }

        $date = (string) ($request->query('date') ?: now()->toDateString());
        $storeId = $request->filled('shop') ? (int) $request->query('shop') : null;

        if ($locked = StoreScope::lockedStoreId()) {
            $storeId = $locked;
        }

        $query = DailySale::query()
            ->with(['store', 'product', 'creator'])
            ->whereDate('sale_date', $date)
            ->when($storeId, fn ($q) => $q->where('store_id', $storeId))
            ->orderBy('store_id')
            ->orderBy('id');

        return $this->csv(
            'daily-register-'.$date.'.csv',
            ['Date', 'Shop', 'Product', 'SKU', 'Batch (FEFO)', 'Expiry', 'Quantity (kg)', 'Rate (INR/kg)', 'Amount (INR)', 'Payment', 'Customer', 'Recorded by'],
            $this->saleRows($query->cursor())
        );
    }

    public function stock(Request $request): StreamedResponse|RedirectResponse
    {
        if (! auth()->check()) {
            return redirect('/admin/login');
        }

        $shop = (string) ($request->query('shop') ?: 'all');

        if ($locked = StoreScope::lockedStoreId()) {
            $shop = (string) $locked;
        }

        $onlyLow = $request->query('only_low') === '1';
        $rows = InventoryService::stockRows($shop, false);

        if ($onlyLow) {
            $rows = array_values(array_filter($rows, fn ($row) => in_array($row['status'], ['low', 'out'], true)));
        }

        return $this->csv(
            'stock-levels-'.now()->toDateString().'.csv',
            ['Shop', 'Product', 'SKU', 'Unit', 'In stock', 'Reorder level', 'Status', 'Nearest expiry', 'To restock'],
            array_map(fn ($row) => [
                $row['store'],
                $row['product'],
                $row['sku'],
                $row['unit'],
                $row['balance'],
                $row['reorder_level'],
                strtoupper($row['status']),
                $row['nearest_expiry'] ?? '',
                $row['restock_qty'],
            ], $rows)
        );
    }

    public function workbook(Request $request): BinaryFileResponse|RedirectResponse
    {
        if (! auth()->check()) {
            return redirect('/admin/login');
        }

        $from = (string) ($request->query('from') ?: now()->startOfMonth()->toDateString());
        $to = (string) ($request->query('to') ?: now()->toDateString());
        $storeId = $request->filled('store_id') ? (int) $request->query('store_id') : null;

        if ($locked = StoreScope::lockedStoreId()) {
            $storeId = $locked;
        }

        $sales = DailySale::query()
            ->with(['store', 'product'])
            ->whereDate('sale_date', '>=', $from)
            ->whereDate('sale_date', '<=', $to)
            ->when($storeId, fn ($q) => $q->where('store_id', $storeId))
            ->orderBy('sale_date')
            ->orderBy('store_id')
            ->orderBy('id')
            ->get();

        $adjustments = StockAdjustment::query()
            ->with(['store', 'product'])
            ->whereDate('adjusted_at', '>=', $from)
            ->whereDate('adjusted_at', '<=', $to)
            ->when($storeId, fn ($q) => $q->where('store_id', $storeId))
            ->orderBy('adjusted_at')
            ->get();

        $stockRows = InventoryService::stockRows($storeId ? (string) $storeId : 'all', false);

        $totalKg = (float) $sales->sum('quantity_kg');
        $totalAmount = (float) $sales->sum('amount');

        $shrinkageTypes = ['wastage', 'spoilage', 'damage', 'count_decrease'];
        $shrinkage = $adjustments->whereIn('type', $shrinkageTypes);
        $wasteKg = (float) $shrinkage->sum('quantity_kg');
        $wasteValue = (float) $shrinkage->sum(fn ($adj) => (float) $adj->quantity_kg * (float) ($adj->product?->default_price ?? 0));

        $shopName = $storeId ? (Store::find($storeId)?->name ?? 'Shop') : 'All shops';

        $dir = storage_path('app/reports');
        File::ensureDirectoryExists($dir);
        $path = $dir.'/meatlife-report-'.now()->format('Ymd-His').'-'.uniqid().'.xlsx';

        $writer = new XlsxWriter();
        $writer->openToFile($path);

        $bold = (new Style())->setFontBold();

        // Summary sheet
        $writer->getCurrentSheet()->setName('Summary');
        $writer->addRow(Row::fromValues(['English Meat Shop — Management Report'], $bold));
        $writer->addRow(Row::fromValues(['Period', $from.' to '.$to]));
        $writer->addRow(Row::fromValues(['Scope', $shopName]));
        $writer->addRow(Row::fromValues(['Generated at', now()->format('d M Y, h:i A')]));
        $writer->addRow(Row::fromValues(['']));
        $writer->addRow(Row::fromValues(['Metric', 'Value'], $bold));
        $writer->addRow(Row::fromValues(['Total sold (kg)', round($totalKg, 3)]));
        $writer->addRow(Row::fromValues(['Total sales (INR)', round($totalAmount, 2)]));
        $writer->addRow(Row::fromValues(['Average rate (INR/kg)', $totalKg > 0 ? round($totalAmount / $totalKg, 2) : 0]));
        $writer->addRow(Row::fromValues(['Wastage (kg)', round($wasteKg, 3)]));
        $writer->addRow(Row::fromValues(['Wastage value (INR)', round($wasteValue, 2)]));
        $writer->addRow(Row::fromValues(['Net after wastage (INR)', round($totalAmount - $wasteValue, 2)]));

        // Daily sales sheet
        $writer->addNewSheetAndMakeItCurrent()->setName('Daily Sales');
        $writer->addRow(Row::fromValues(['Date', 'Shop', 'Product', 'SKU', 'Batch (FEFO)', 'Expiry', 'Quantity (kg)', 'Rate (INR/kg)', 'Amount (INR)', 'Payment', 'Customer'], $bold));
        foreach ($sales as $sale) {
            $allocation = InventoryService::allocationForSale($sale);

            $writer->addRow(Row::fromValues([
                $sale->sale_date?->toDateString() ?? '',
                $sale->store?->name ?? '',
                $sale->product?->name ?? '',
                $sale->product?->sku ?? '',
                $allocation['label'] ?? '—',
                $allocation['expiry'] ?? '',
                (float) $sale->quantity_kg,
                (float) $sale->rate_per_kg,
                (float) $sale->amount,
                $sale->payment_mode ?? '',
                $sale->customer_name ?? '',
            ]));
        }

        // Shop performance sheet (with wastage / net / stock value).
        $writer->addNewSheetAndMakeItCurrent()->setName('Shop Performance');
        $writer->addRow(Row::fromValues(['Shop', 'Kg sold', 'Sales (INR)', 'Avg rate (INR/kg)', 'Entries', 'Wastage (kg)', 'Wastage (INR)', 'Net after wastage (INR)', 'Wastage %', 'Stock value (INR)', 'Low items'], $bold));

        $wastageByStore = $shrinkage->groupBy('store_id')->map(fn ($rows) => [
            'kg' => (float) $rows->sum('quantity_kg'),
            'value' => (float) $rows->sum(fn ($adj) => (float) $adj->quantity_kg * (float) ($adj->product?->default_price ?? 0)),
        ]);

        $productPrices = Product::pluck('default_price', 'id');

        $perShop = $sales->groupBy('store_id')->map(function ($shopSales, $sid) use ($wastageByStore, $productPrices) {
            $kg = (float) $shopSales->sum('quantity_kg');
            $amount = (float) $shopSales->sum('amount');
            $waste = $wastageByStore[$sid] ?? ['kg' => 0.0, 'value' => 0.0];

            $stockRows = InventoryService::stockRows((string) $sid, false);
            $stockValue = 0.0;
            $lowItems = 0;

            foreach ($stockRows as $row) {
                $stockValue += $row['balance'] * (float) ($productPrices[$row['product_id']] ?? 0);

                if (in_array($row['status'], ['low', 'out'], true)) {
                    $lowItems++;
                }
            }

            $wasteValue = (float) $waste['value'];

            return [
                'shop' => Store::find($sid)?->name ?? '—',
                'kg' => $kg,
                'amount' => $amount,
                'avg' => $kg > 0 ? $amount / $kg : 0,
                'entries' => $shopSales->count(),
                'waste_kg' => (float) $waste['kg'],
                'waste_value' => $wasteValue,
                'net' => max(0.0, $amount - $wasteValue),
                'waste_pct' => $amount > 0 ? ($wasteValue / $amount) * 100 : 0,
                'stock_value' => $stockValue,
                'low_items' => $lowItems,
            ];
        })->sortByDesc('amount');

        foreach ($perShop as $row) {
            $writer->addRow(Row::fromValues([
                $row['shop'],
                round($row['kg'], 3),
                round($row['amount'], 2),
                round($row['avg'], 2),
                $row['entries'],
                round($row['waste_kg'], 3),
                round($row['waste_value'], 2),
                round($row['net'], 2),
                round($row['waste_pct'], 2),
                round($row['stock_value'], 2),
                $row['low_items'],
            ]));
        }

        // Stock levels sheet
        $writer->addNewSheetAndMakeItCurrent()->setName('Stock Levels');
        $writer->addRow(Row::fromValues(['Shop', 'Product', 'SKU', 'Unit', 'In stock', 'Reorder level', 'Status', 'Nearest expiry', 'To restock'], $bold));
        foreach ($stockRows as $row) {
            $writer->addRow(Row::fromValues([
                $row['store'],
                $row['product'],
                $row['sku'],
                $row['unit'],
                $row['balance'],
                $row['reorder_level'],
                strtoupper($row['status']),
                $row['nearest_expiry'] ?? '',
                $row['restock_qty'],
            ]));
        }

        // Wastage sheet
        $writer->addNewSheetAndMakeItCurrent()->setName('Wastage');
        $writer->addRow(Row::fromValues(['Date', 'Shop', 'Product', 'Type', 'Quantity (kg)', 'Value (INR)', 'Notes'], $bold));
        foreach ($adjustments as $adjustment) {
            $writer->addRow(Row::fromValues([
                $adjustment->adjusted_at?->toDateString() ?? '',
                $adjustment->store?->name ?? 'Plant / Warehouse',
                $adjustment->product?->name ?? '',
                StockAdjustment::TYPES[$adjustment->type] ?? $adjustment->type,
                (float) $adjustment->quantity_kg,
                round((float) $adjustment->quantity_kg * (float) ($adjustment->product?->default_price ?? 0), 2),
                $adjustment->notes ?? '',
            ]));
        }

        // Customers sheet (named sales only).
        $writer->addNewSheetAndMakeItCurrent()->setName('Customers');
        $writer->addRow(Row::fromValues(['Customer', 'Entries', 'Kg sold', 'Sales (INR)', 'Avg rate (INR/kg)', 'Share of sales (%)'], $bold));

        $customerRows = $sales
            ->filter(fn ($sale) => filled($sale->customer_name))
            ->groupBy('customer_name')
            ->map(function ($customerSales) {
                $kg = (float) $customerSales->sum('quantity_kg');
                $amount = (float) $customerSales->sum('amount');

                return [
                    'customer' => $customerSales->first()->customer_name,
                    'entries' => $customerSales->count(),
                    'kg' => $kg,
                    'amount' => $amount,
                    'avg' => $kg > 0 ? $amount / $kg : 0,
                ];
            })
            ->sortByDesc('amount');

        foreach ($customerRows as $row) {
            $writer->addRow(Row::fromValues([
                $row['customer'],
                $row['entries'],
                round($row['kg'], 3),
                round($row['amount'], 2),
                round($row['avg'], 2),
                $totalAmount > 0 ? round(($row['amount'] / $totalAmount) * 100, 2) : 0,
            ]));
        }

        // Monthly sales targets sheet (month of the period end).
        $writer->addNewSheetAndMakeItCurrent()->setName('Sales Targets');
        $writer->addRow(Row::fromValues(['Month', 'Shop', 'Target (INR)', 'Actual (INR)', 'Achievement (%)', 'Status', 'Days elapsed', 'Projected month-end (INR)', 'Projected % of target', 'Needed per day (INR)'], $bold));

        $targetMonth = Carbon::parse($to)->startOfMonth();

        $daysInMonth = $targetMonth->daysInMonth;
        $isCurrentMonth = $targetMonth->isSameMonth(now());
        $isPastMonth = $targetMonth->lt(now()->startOfMonth());
        $daysElapsed = $isCurrentMonth ? min(now()->day, $daysInMonth) : ($isPastMonth ? $daysInMonth : 0);
        $daysRemaining = max(0, $daysInMonth - $daysElapsed);

        $targets = SalesTarget::query()
            ->whereDate('month', $targetMonth->toDateString())
            ->when($storeId, fn ($q) => $q->where('store_id', $storeId))
            ->with('store')
            ->get();

        $monthSales = DailySale::query()
            ->whereDate('sale_date', '>=', $targetMonth->toDateString())
            ->whereDate('sale_date', '<=', $targetMonth->copy()->endOfMonth()->toDateString())
            ->when($storeId, fn ($q) => $q->where('store_id', $storeId))
            ->selectRaw('store_id, SUM(amount) as amount')
            ->groupBy('store_id')
            ->pluck('amount', 'store_id');

        foreach ($targets as $target) {
            $targetAmount = (float) $target->target_amount;
            $actual = (float) ($monthSales[$target->store_id] ?? 0);
            $achievement = $targetAmount > 0 ? ($actual / $targetAmount) * 100 : 0;
            $projected = $daysElapsed > 0 ? ($actual / $daysElapsed) * $daysInMonth : 0;
            $neededPerDay = $daysRemaining > 0 ? max(0, ($targetAmount - $actual) / $daysRemaining) : 0;

            $writer->addRow(Row::fromValues([
                $targetMonth->format('F Y'),
                $target->store?->name ?? '—',
                round($targetAmount, 2),
                round($actual, 2),
                round($achievement, 2),
                $achievement >= 100 ? 'Achieved' : ($achievement >= 80 ? 'Near target' : 'Below target'),
                $daysElapsed,
                round($projected, 2),
                $targetAmount > 0 ? round(($projected / $targetAmount) * 100, 2) : 0,
                round($neededPerDay, 2),
            ]));
        }

        // Expiring stock sheet (remaining layers expiring within 30 days or expired).
        $writer->addNewSheetAndMakeItCurrent()->setName('Expiring Stock');
        $writer->addRow(Row::fromValues(['Location', 'Product', 'Batch / lot', 'Remaining', 'Unit', 'Expiry', 'Days left', 'Status'], $bold));

        $expiring = InventoryService::expiringLayers(30);

        if ($storeId) {
            $storeName = Store::find($storeId)?->name;
            $expiring = array_values(array_filter($expiring, fn ($row) => $row['location'] === $storeName));
        }

        foreach ($expiring as $row) {
            $status = $row['days'] < 0 ? 'Expired' : ($row['days'] <= 3 ? 'Use first' : ($row['days'] <= 7 ? 'Expiring soon' : 'OK'));

            $writer->addRow(Row::fromValues([
                $row['location'],
                $row['product'],
                $row['batch'],
                $row['remaining'],
                $row['unit'],
                $row['expiry'],
                $row['days'],
                $status,
            ]));
        }

        $writer->close();

        return response()
            ->download($path, 'english-meat-shop-report-'.$from.'-to-'.$to.'.xlsx')
            ->deleteFileAfterSend(true);
    }

    protected function saleRows(iterable $sales): array
    {
        $rows = [];

        foreach ($sales as $sale) {
            $allocation = $sale instanceof DailySale ? InventoryService::allocationForSale($sale) : null;

            $rows[] = [
                $sale->sale_date?->toDateString() ?? '',
                $sale->store?->name ?? '',
                $sale->product?->name ?? '',
                $sale->product?->sku ?? '',
                $allocation['label'] ?? '—',
                $allocation['expiry'] ?? '',
                number_format((float) $sale->quantity_kg, 3, '.', ''),
                number_format((float) $sale->rate_per_kg, 2, '.', ''),
                number_format((float) $sale->amount, 2, '.', ''),
                $sale->payment_mode ?? '',
                $sale->customer_name ?? '',
                $sale->creator?->name ?? '',
            ];
        }

        return $rows;
    }

    protected function csv(string $filename, array $header, array $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($header, $rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $header);

            foreach ($rows as $row) {
                fputcsv($out, $row);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
