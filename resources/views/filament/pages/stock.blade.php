<x-filament-panels::page>
    @include('filament.partials.ui-styles')

    <div class="emsp-card" style="margin-bottom:1.25rem">
        <form method="GET" action="{{ url()->current() }}" class="emsp-filter-bar">
            @if (! $locked)
                <div class="emsp-field">
                    <label>Shop<x-emsp-info tip="Choose the shop or Plant / Warehouse to view. Managers only see their own shop." /></label>
                    <select name="shop" class="emsp-input">
                        <option value="all" @selected($selectedShop === 'all')>All shops</option>
                        @foreach ($shopOptions as $id => $name)
                            <option value="{{ $id }}" @selected($selectedShop === (string) $id)>{{ $name }}</option>
                        @endforeach
                        <option value="plant" @selected($selectedShop === 'plant')>Plant / Warehouse</option>
                    </select>
                </div>
            @endif

            <label class="emsp-check">
                <input type="checkbox" name="only_low" value="1" @checked($onlyLow) />
                Only low / out of stock
                <x-emsp-info tip="Tick to show only products below their reorder level or out of stock. Untick to see all stock rows." />
            </label>

            <button type="submit" class="emsp-btn">Apply<x-emsp-info tip="Refresh the list using the chosen shop and the low-stock filter." /></button>
            <a href="{{ route('exports.stock', array_filter(['shop' => $locked ? null : $selectedShop, 'only_low' => $onlyLow ? 1 : null])) }}" class="emsp-btn emsp-btn-light">Export CSV<x-emsp-info tip="Download the stock rows currently shown (shop + low-stock filter applied) as a CSV file that opens in Excel." /></a>
            <a href="{{ \App\Filament\Pages\ExpiryTrackerPage::getUrl() }}" class="emsp-btn emsp-btn-light">Expiry tracker<x-emsp-info tip="Open the Expiry Tracker: remaining stock batches expiring within 30 days or already expired, with days left." /></a>
            @if (! $locked)
                <a href="{{ \App\Filament\Pages\AnimalStockPage::getUrl() }}" class="emsp-btn emsp-btn-light">Animal stock<x-emsp-info tip="Open the plant's live animal stock: animals on hand, animals cut, deadstock, meat produced and yield for every animal lot." /></a>
            @endif
        </form>
    </div>

    <div class="emsp-kpi-grid">
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#7a1e2b"></span>
            <div>
                <div class="emsp-kpi-label">Viewing<x-emsp-info tip="The shop or Plant/Warehouse whose stock is shown on this page." /></div>
                <div class="emsp-kpi-value" style="font-size:1rem">{{ $scopeLabel }}</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#2f7d5b"></span>
            <div>
                <div class="emsp-kpi-label">Healthy<x-emsp-info tip="Products whose stock is at or above their effective reorder level." /></div>
                <div class="emsp-kpi-value">{{ $summary['ok'] }}</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#c9963c"></span>
            <div>
                <div class="emsp-kpi-label">Low stock<x-emsp-info tip="Products with stock below the reorder level — they need restocking. The reorder level can be the product default or a shop-specific override." /></div>
                <div class="emsp-kpi-value">{{ $summary['low'] }}</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#c0392b"></span>
            <div>
                <div class="emsp-kpi-label">Out of stock<x-emsp-info tip="Products with zero (or negative) stock at this shop." /></div>
                <div class="emsp-kpi-value">{{ $summary['out'] }}</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#2f7d5b"></span>
            <div>
                <div class="emsp-kpi-label">Stock value<x-emsp-info tip="Current stock quantity × each product's list price. This is the value of stock shown on this page, not a purchase cost." /></div>
                <div class="emsp-kpi-value">₹{{ number_format($stockValue, 2) }}</div>
                <div class="emsp-kpi-sub">at list price</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#c9963c"></span>
            <div>
                <div class="emsp-kpi-label">Restock value needed<x-emsp-info tip="Cost at list price to bring every low/out product up to its reorder level (quantity to restock × list price)." /></div>
                <div class="emsp-kpi-value">₹{{ number_format($restockValue, 2) }}</div>
                <div class="emsp-kpi-sub">to reach reorder levels</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#c0392b"></span>
            <div>
                <div class="emsp-kpi-label">Expiring ≤ 7 days<x-emsp-info tip="Number of products whose oldest remaining stock batch expires within 7 days (already expired batches count too). Open the Expiry tracker for details." /></div>
                <div class="emsp-kpi-value">{{ $expiringCount }}</div>
                <div class="emsp-kpi-sub">products with stock expiring</div>
            </div>
        </div>
    </div>

    <x-filament::section :heading="'Stock within '.$scopeLabel" description="Green = healthy · amber = below reorder level · red = out of stock." icon="heroicon-m-cube">
        <div style="overflow-x:auto">
            <table class="emsp-table emsp-table-responsive">
                <thead>
                    <tr>
                        @if (! $locked)
                            <th>Shop</th>
                        @endif
                        <th>Product</th>
                        <th>SKU</th>
                        <th class="num">In stock / reorder level<x-emsp-info tip="Current stock quantity, a bar showing it against the reorder level, and the reorder level itself. Below the level = Low; at zero = Out." /></th>
                        <th>Status<x-emsp-info tip="OK = at or above the reorder level. Low = below the reorder level. Out of stock = zero stock." /></th>
                        <th>Nearest expiry<x-emsp-info tip="Earliest expiry among the oldest stock batches still on hand (FEFO: oldest stock is used/sold first). Red = expired or ≤3 days; amber = ≤7 days; green = later." /></th>
                        <th class="num">To restock<x-emsp-info tip="Quantity needed to reach the reorder level. Managers can press Request restock to ask the plant for it." /></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $row)
                        @php
                            $reorder = $row['reorder_level'];
                            $pct = $reorder > 0 ? min(100, max(0, ($row['balance'] / $reorder) * 100)) : 100;
                            $barClass = $row['status'] === 'out' ? 'emsp-bar-danger' : ($row['status'] === 'low' ? 'emsp-bar-warning' : 'emsp-bar-success');
                        @endphp
                        <tr>
                            @if (! $locked)
                                <td data-label="Shop">{{ $row['store'] }}</td>
                            @endif
                            <td data-label="Product" style="font-weight:600">{{ $row['product'] }}</td>
                            <td data-label="SKU" style="font-family:ui-monospace,monospace;font-size:.78rem;color:#6b7280">{{ $row['sku'] }}</td>
                            <td class="num" data-label="In stock">
                                <div>{{ number_format($row['balance'], 3) }} {{ $row['unit'] }}</div>
                                <div class="emsp-bar"><div class="emsp-bar-fill {{ $barClass }}" style="width: {{ $pct }}%"></div></div>
                                <div style="font-size:.75rem;color:#6b7280;margin-top:.15rem">Reorder: {{ number_format($reorder, 3) }}</div>
                            </td>
                            <td data-label="Status">
                                @if ($row['status'] === 'out')
                                    <span class="emsp-badge emsp-badge-danger">Out of stock</span>
                                @elseif ($row['status'] === 'low')
                                    <span class="emsp-badge emsp-badge-warning">Low</span>
                                @else
                                    <span class="emsp-badge emsp-badge-success">OK</span>
                                @endif
                            </td>
                            <td data-label="Nearest expiry">
                                @if ($row['nearest_expiry'])
                                    @php
                                        $expDays = $row['days_to_expiry'];
                                        $expiryBadge = $expDays < 0 ? 'emsp-badge-danger' : ($expDays <= 3 ? 'emsp-badge-danger' : ($expDays <= 7 ? 'emsp-badge-warning' : 'emsp-badge-success'));
                                    @endphp
                                    <span class="emsp-badge {{ $expiryBadge }}">
                                        {{ \Carbon\Carbon::parse($row['nearest_expiry'])->format('d M Y') }}
                                        @if ($expDays < 0) · Expired @elseif ($expDays === 0) · Today @else · {{ $expDays }}d @endif
                                    </span>
                                @else
                                    <span class="emsp-muted">—</span>
                                @endif
                            </td>
                            <td class="num" data-label="To restock" style="font-weight:700">
                                {{ $row['restock_qty'] > 0 ? number_format($row['restock_qty'], 3).' '.$row['unit'] : '—' }}
                                @if ($locked && $row['restock_qty'] > 0)
                                    <div style="margin-top:.4rem">
                                        <a href="{{ \App\Filament\Resources\RestockRequestResource::getUrl('create', ['product_id' => $row['product_id'], 'quantity' => $row['restock_qty']]) }}" class="emsp-btn" style="height:1.9rem;padding:0 .65rem;font-size:.75rem">Request restock<x-emsp-info tip="Open a restock request for this product with the suggested quantity pre-filled. The plant/admin team is notified; stock is added only after they create and deliver a distribution." /></a>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $locked ? 6 : 7 }}" class="emsp-empty">No stock rows match.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-filament::section>
</x-filament-panels::page>
