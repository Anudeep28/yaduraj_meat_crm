<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\CutBatch;
use App\Models\DailySale;
use App\Models\Deadstock;
use App\Models\Distribution;
use App\Models\Lot;
use App\Models\ManufacturingBatch;
use App\Models\Order;
use App\Models\Product;
use App\Models\RestockRequest;
use App\Models\SalesTarget;
use App\Models\StockAdjustment;
use App\Models\Store;
use App\Models\StoreReorderLevel;
use App\Models\TemperatureLog;
use App\Models\User;
use App\Services\InventoryService;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $plant = Store::firstOrCreate(
            ['code' => 'PLANT'],
            ['name' => 'English Meat Shop — Processing Plant', 'address' => 'Industrial Area, Pune']
        );

        $shop = Store::firstOrCreate(
            ['code' => 'SHOP-01'],
            ['name' => 'English Meat Shop — FC Road', 'manager_name' => 'Rahul K.', 'address' => 'FC Road, Pune', 'phone' => '+91 90000 00002']
        );

        $shop2 = Store::firstOrCreate(
            ['code' => 'SHOP-02'],
            ['name' => 'English Meat Shop — Baner', 'manager_name' => 'Priya S.', 'address' => 'Baner Road, Pune', 'phone' => '+91 90000 00003']
        );

        // Shop managers: login IDs bound to their assigned shop.
        $managerPassword = env('DEMO_MANAGER_PASSWORD', 'Manager@123');

        $manager1 = User::firstOrCreate(
            ['email' => 'manager.fcroad@englishmeatshop.test'],
            ['name' => 'Rahul K.', 'password' => $managerPassword, 'store_id' => $shop->id]
        );
        if (! $manager1->store_id) {
            $manager1->update(['store_id' => $shop->id]);
        }
        $manager1->syncRoles('shop-manager');

        $manager2 = User::firstOrCreate(
            ['email' => 'manager.baner@englishmeatshop.test'],
            ['name' => 'Priya S.', 'password' => $managerPassword, 'store_id' => $shop2->id]
        );
        if (! $manager2->store_id) {
            $manager2->update(['store_id' => $shop2->id]);
        }
        $manager2->syncRoles('shop-manager');

        $customer = Customer::firstOrCreate(
            ['code' => 'CUS-DEMO-01'],
            ['name' => 'City Grill Restaurants', 'type' => 'business', 'contact_person' => 'Sara D.', 'email' => 'buyer@citygrill.example', 'tax_id' => 'GSTIN12345']
        );

        // Products are sold by weight (kg) with a reorder (minimum stock) level.
        $mince = Product::firstOrCreate(
            ['sku' => 'PORK-MINCE'],
            ['name' => 'Pork Mince', 'category' => 'mince', 'unit' => 'kg', 'default_price' => 280, 'reorder_level' => 100]
        );

        $sausage = Product::firstOrCreate(
            ['sku' => 'PORK-SAU'],
            ['name' => 'Pork Sausage', 'category' => 'sausage', 'unit' => 'kg', 'default_price' => 320, 'reorder_level' => 100]
        );

        $belly = Product::firstOrCreate(
            ['sku' => 'PORK-BELLY'],
            ['name' => 'Pork Belly (Primal)', 'category' => 'primal', 'unit' => 'kg', 'default_price' => 420, 'reorder_level' => 50]
        );

        $burger = Product::firstOrCreate(
            ['sku' => 'PORK-BURGER'],
            ['name' => 'Pork Burger Patty', 'category' => 'burger', 'unit' => 'kg', 'default_price' => 360, 'reorder_level' => 70]
        );

        // Shelf life (days) drives automatic expiry dates for new manufacturing batches.
        $mince->update(['shelf_life_days' => 3]);
        $sausage->update(['shelf_life_days' => 5]);
        $belly->update(['shelf_life_days' => 7]);
        $burger->update(['shelf_life_days' => 30]);

        // Animal lot: 10 live pigs at the plant; 5 cut, 1 died before cutting, 4 live.
        $lot = Lot::firstOrCreate(
            ['code' => 'LOT-DEMO-01'],
            [
                'species' => 'pork',
                'purpose' => 'cutting',
                'animal_count' => 10,
                'live_weight_kg' => 1760,
                'status' => 'cut',
            ]
        );

        // Cutting record: 5 animals cut → butchering rows (leg pieces, head, loin,
        // belly/ribs, mince/trim) = 600 kg of meat produced.
        $cut = CutBatch::firstOrCreate(
            ['code' => 'CUT-DEMO-01'],
            [
                'lot_id' => $lot->id,
                'animals_cut' => 5,
                'cut_rows' => [
                    ['part' => 'leg_piece', 'pieces' => 5, 'weight_kg' => 240],
                    ['part' => 'head', 'pieces' => 5, 'weight_kg' => 25],
                    ['part' => 'loin', 'pieces' => 5, 'weight_kg' => 110],
                    ['part' => 'belly_ribs', 'pieces' => 5, 'weight_kg' => 95],
                    ['part' => 'mince_trim', 'pieces' => 5, 'weight_kg' => 130],
                ],
                'cut_at' => now()->subDays(2),
                'expiry_date' => now()->addDays(4),
            ]
        );

        // Deadstock: one animal from the lot died before cutting.
        Deadstock::firstOrCreate(
            ['code' => 'DS-DEMO-01'],
            [
                'lot_id' => $lot->id,
                'animal_count' => 1,
                'weight_kg' => 85,
                'reason' => 'illness',
                'recorded_at' => now()->subDays(3),
                'notes' => 'Demo deadstock — died before cutting',
            ]
        );

        // A second animal lot awaiting cutting: 6 live goats at the plant.
        $liveLot = Lot::firstOrCreate(
            ['code' => 'LOT-DEMO-02'],
            [
                'species' => 'goat',
                'purpose' => 'cutting',
                'animal_count' => 6,
                'live_weight_kg' => 210,
                'status' => 'live',
                'notes' => 'Demo — live goats awaiting cutting',
            ]
        );

        // Manufacturing batches + stock received at the plant.
        $mfgSpecs = [
            ['MFG-DEMO-01', $mince, 500],
            ['MFG-DEMO-02', $sausage, 220],
            ['MFG-DEMO-03', $belly, 160],
            ['MFG-DEMO-04', $burger, 190],
        ];

        foreach ($mfgSpecs as [$code, $product, $qty]) {
            $shelfLife = (int) ($product->shelf_life_days ?? 0);
            $defaultExpiry = $shelfLife > 0 ? now()->subDay()->addDays($shelfLife)->toDateString() : null;

            $mfg = ManufacturingBatch::firstOrCreate(
                ['code' => $code],
                [
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'unit' => 'kg',
                    'produced_at' => now()->subDays(1),
                    'expiry_date' => $defaultExpiry,
                ]
            );

            // Keep demo batch expiry aligned with the product shelf life.
            if ($defaultExpiry && $mfg->expiry_date?->toDateString() !== $defaultExpiry) {
                $mfg->update(['expiry_date' => $defaultExpiry]);
            }

            if ($code === 'MFG-DEMO-01') {
                $mfg->cutBatches()->syncWithoutDetaching([$cut->id => ['quantity_kg' => 500]]);
            }

            if (! $mfg->stockMovements()->exists()) {
                InventoryService::recordIn(null, $product->id, $qty, 'kg', $mfg, $lot->id, null, $mfg->id, $mfg->expiry_date?->toDateString());
            }
        }

        // Ship stock to each shop and deliver it.
        $distSpecs = [
            ['DST-DEMO-01', $shop, [
                [$mince, 250], [$sausage, 120], [$belly, 80], [$burger, 90],
            ]],
            ['DST-DEMO-02', $shop2, [
                [$mince, 150], [$sausage, 72], [$belly, 60], [$burger, 80],
            ]],
        ];

        foreach ($distSpecs as [$code, $targetShop, $items]) {
            $dist = Distribution::firstOrCreate(
                ['code' => $code],
                [
                    'from_store_id' => null,
                    'to_store_id' => $targetShop->id,
                    'vehicle_number' => 'MH12-AB-1234',
                    'driver_name' => 'Suresh',
                    'temperature_c' => 2.0,
                    'dispatched_at' => now()->subHours(6),
                    'status' => 'drafted',
                ]
            );

            if ($dist->items()->count() === 0) {
                foreach ($items as [$product, $qty]) {
                    $dist->items()->create([
                        'product_id' => $product->id,
                        'lot_id' => $lot->id,
                        'quantity' => $qty,
                        'unit' => 'kg',
                    ]);
                }
            }

            $dist->deliver();
        }

        // A business order at FC Road (confirm deducts stock).
        $order = Order::firstOrCreate(
            ['order_number' => 'ORD-DEMO-01'],
            [
                'store_id' => $shop->id,
                'customer_id' => $customer->id,
                'type' => 'business',
                'status' => 'draft',
                'ordered_at' => now()->subHours(2),
            ]
        );

        if ($order->items()->count() === 0) {
            $order->items()->create([
                'product_id' => $mince->id,
                'lot_id' => $lot->id,
                'quantity' => 20,
                'unit' => 'kg',
                'unit_price' => 280,
            ]);
        }

        $order->recalculateTotals();
        $order->confirm();

        // Daily sales register — recording these deducts shop stock automatically.
        $productIds = Product::pluck('id', 'sku');
        $managerByStore = [$shop->id => $manager1->id, $shop2->id => $manager2->id];

        $sales = [
            // [store, days ago, sku, kg, ₹/kg, customer]
            [$shop, 0, 'PORK-MINCE', 40, 280.00, 'Rahul K.'],
            [$shop, 0, 'PORK-SAU', 25, 320.00, 'Priya S.'],
            [$shop, 1, 'PORK-MINCE', 35, 280.00, 'Rahul K.'],
            [$shop, 1, 'PORK-BELLY', 20, 420.00, 'Walk-in'],
            [$shop, 2, 'PORK-BURGER', 30, 360.00, 'Amit P.'],
            [$shop, 3, 'PORK-MINCE', 28, 280.00, 'Neha D.'],
            [$shop2, 0, 'PORK-MINCE', 30, 285.00, 'Sunil M.'],
            [$shop2, 0, 'PORK-SAU', 18, 325.00, 'Walk-in'],
            [$shop2, 1, 'PORK-BELLY', 15, 430.00, 'Kiran J.'],
            [$shop2, 1, 'PORK-MINCE', 22, 285.00, 'Sunil M.'],
            [$shop2, 2, 'PORK-BURGER', 20, 360.00, 'Walk-in'],
        ];

        // Daily sales are date-relative, so only seed them once (on a fresh DB);
        // otherwise every calendar-day restart would add another day of demo sales.
        if (DailySale::count() === 0) {
            foreach ($sales as [$store, $daysAgo, $sku, $kg, $rate, $customer]) {
                $productId = $productIds[$sku] ?? null;

                if (! $productId) {
                    continue;
                }

                DailySale::firstOrCreate(
                    [
                        'store_id' => $store->id,
                        'sale_date' => now()->subDays($daysAgo)->toDateString(),
                        'product_id' => $productId,
                    ],
                    [
                        'quantity_kg' => $kg,
                        'rate_per_kg' => $rate,
                        'amount' => round($kg * $rate, 2),
                        'payment_mode' => 'cash',
                        'customer_name' => $customer,
                        'created_by' => $managerByStore[$store->id] ?? null,
                    ]
                );
            }
        }

        // Backfill customer names on existing demo sales (idempotent; only when blank).
        foreach ($sales as [$store, $daysAgo, $sku, $kg, $rate, $customer]) {
            $productId = $productIds[$sku] ?? null;

            if (! $productId) {
                continue;
            }

            $sale = DailySale::query()
                ->where('store_id', $store->id)
                ->whereDate('sale_date', now()->subDays($daysAgo)->toDateString())
                ->where('product_id', $productId)
                ->first();

            if ($sale && blank($sale->customer_name)) {
                $sale->update(['customer_name' => $customer]);
            }
        }

        // Demo restock request (FC Road is low on sausage).
        RestockRequest::firstOrCreate(
            ['store_id' => $shop->id, 'product_id' => $sausage->id, 'status' => 'requested'],
            [
                'quantity_kg' => 5,
                'notes' => 'Demo restock request (low stock)',
                'requested_by' => $manager1->id,
                'requested_at' => now()->subHours(3),
            ]
        );

        // Demo wastage adjustment (reduces FC Road mince stock by 2 kg).
        StockAdjustment::firstOrCreate(
            ['store_id' => $shop->id, 'product_id' => $mince->id, 'type' => 'wastage', 'notes' => 'Demo wastage'],
            [
                'quantity_kg' => 2,
                'adjusted_at' => now()->subHour(),
                'created_by' => $manager1->id,
            ]
        );

        // Demo per-shop reorder level: Baner keeps a lower mince threshold (95 kg).
        StoreReorderLevel::updateOrCreate(
            ['store_id' => $shop2->id, 'product_id' => $mince->id],
            ['reorder_level' => 95]
        );

        // Demo monthly sales targets for the current month.
        SalesTarget::updateOrCreate(
            ['store_id' => $shop->id, 'month' => now()->startOfMonth()->toDateString()],
            ['target_amount' => 55000]
        );
        SalesTarget::updateOrCreate(
            ['store_id' => $shop2->id, 'month' => now()->startOfMonth()->toDateString()],
            ['target_amount' => 45000]
        );

        // Seven days of demo cold-chain readings, including a few excursions,
        // so the temperature chart and safe-zone band have something to show.
        $temperatureAnchor = now()->subHours(2)->startOfMinute();
        $temperatureSeries = [
            'cold_room' => [3.1, 2.8, 3.4, 2.6, -1.8, 2.7, 2.5],
            'plant_chiller' => [3.8, 4.1, 3.6, 4.0, 8.8, 3.9, 4.2],
            'vehicle' => [3.0, 4.5, 5.2, 3.9, 4.3, 9.6, 4.1],
            'store_chiller' => [4.0, 3.7, 4.4, 3.9, 4.1, 3.8, 2.9],
        ];

        foreach ($temperatureSeries as $location => $temperatures) {
            $lastIndex = count($temperatures) - 1;

            foreach ($temperatures as $index => $temperature) {
                $daysAgo = $lastIndex - $index;
                $note = ($location === 'cold_room' && $daysAgo === 0)
                    ? 'Demo cold-room reading'
                    : 'Demo cold-chain log: '.$location.' day '.$daysAgo;

                TemperatureLog::updateOrCreate(
                    ['notes' => $note],
                    [
                        'location' => $location,
                        'temperature_c' => $temperature,
                        'logged_at' => $temperatureAnchor->copy()->subDays($daysAgo),
                    ]
                );
            }
        }

        $this->command->info('English Meat Shop demo data seeded (idempotent).');
    }
}
