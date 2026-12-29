<x-filament-panels::page>
    @include('filament.partials.ui-styles')

    <div class="emsp-card" style="margin-bottom:1.25rem">
        <form method="GET" action="{{ url()->current() }}" class="emsp-filter-bar">
            <div class="emsp-field">
                <label>From<x-emsp-info tip="Start date of the report period (inclusive). Defaults to the first day of this month." /></label>
                <input type="date" name="from" value="{{ $periodFrom }}" class="emsp-input" />
            </div>
            <div class="emsp-field">
                <label>To<x-emsp-info tip="End date of the report period (inclusive). Defaults to today. The month of this date decides which Monthly sales target is shown." /></label>
                <input type="date" name="to" value="{{ $periodTo }}" class="emsp-input" />
            </div>
            @if (! $locked)
                <div class="emsp-field">
                    <label>Shop<x-emsp-info tip="Choose one shop or all shops. Managers only see their own shop." /></label>
                    <select name="store_id" class="emsp-input">
                        <option value="">All shops</option>
                        @foreach ($storeOptions as $id => $name)
                            <option value="{{ $id }}" @selected($selectedStoreId == $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <button type="submit" class="emsp-btn">Apply<x-emsp-info tip="Recalculate the report for the selected period and shop." /></button>
            <a href="{{ route('exports.sales', array_filter(['from' => $periodFrom, 'to' => $periodTo, 'store_id' => $locked ? null : $selectedStoreId])) }}" class="emsp-btn emsp-btn-light">Export CSV<x-emsp-info tip="Download the daily sales rows for this period and shop as a CSV file (includes Batch (FEFO) and Expiry)." /></a>
            <a href="{{ route('exports.workbook', array_filter(['from' => $periodFrom, 'to' => $periodTo, 'store_id' => $locked ? null : $selectedStoreId])) }}" class="emsp-btn emsp-btn-light">Excel report<x-emsp-info tip="Download one Excel workbook with 8 sheets: Summary, Daily Sales, Shop Performance, Stock Levels, Wastage, Customers, Sales Targets, Expiring Stock." /></a>
        </form>
    </div>

    @php
        $maxShopSales = max(1, count($shopRows) ? max(array_column($shopRows, 'total_amount')) : 0);
        $maxProductSales = max(1, count($productRows) ? max(array_column($productRows, 'total_amount')) : 0);
        $topShop = $shopRows[0]['shop'] ?? '—';
        $netAfterWastage = max(0, $totals['amount'] - $wastage['value']);
        $wastagePct = $totals['amount'] > 0 ? ($wastage['value'] / $totals['amount']) * 100 : 0;
    @endphp

    <div class="emsp-kpi-grid">
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#7a1e2b"></span>
            <div>
                <div class="emsp-kpi-label">Total sold<x-emsp-info tip="Total kilograms sold in the selected period and shop(s), from Daily Sales." /></div>
                <div class="emsp-kpi-value">{{ number_format($totals['kg'], 3) }} kg</div>
                <div class="emsp-kpi-sub">{{ $periodFrom }} → {{ $periodTo }}</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#c9963c"></span>
            <div>
                <div class="emsp-kpi-label">Total sales<x-emsp-info tip="Total sales value (₹) in the selected period and shop(s). Each sale amount = quantity × rate." /></div>
                <div class="emsp-kpi-value">₹{{ number_format($totals['amount'], 2) }}</div>
                <div class="emsp-kpi-sub">All selected shops</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#2f7d5b"></span>
            <div>
                <div class="emsp-kpi-label">Average rate<x-emsp-info tip="Weighted average price: total sales ÷ total kg sold. Not a simple average of rates." /></div>
                <div class="emsp-kpi-value">₹{{ number_format($totals['avg_rate'], 2) }}/kg</div>
                <div class="emsp-kpi-sub">Weighted by kg sold</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#5e1620"></span>
            <div>
                <div class="emsp-kpi-label">Top shop<x-emsp-info tip="The shop with the highest sales value in this period. Managers always see their own shop here." /></div>
                <div class="emsp-kpi-value" style="font-size:.95rem">{{ $topShop }}</div>
                <div class="emsp-kpi-sub">by sales value</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#c0392b"></span>
            <div>
                <div class="emsp-kpi-label">Wastage (kg)<x-emsp-info tip="Kilograms lost through wastage, spoilage, damage and count-decrease stock adjustments in this period (from Stock Adjustments)." /></div>
                <div class="emsp-kpi-value">{{ number_format($wastage['kg'], 3) }} kg</div>
                <div class="emsp-kpi-sub">wastage · spoilage · damage</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#8f241d"></span>
            <div>
                <div class="emsp-kpi-label">Wastage value<x-emsp-info tip="Wastage kg × each product's list price — the value of lost stock at selling price." /></div>
                <div class="emsp-kpi-value">₹{{ number_format($wastage['value'], 2) }}</div>
                <div class="emsp-kpi-sub">at list price</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#2f7d5b"></span>
            <div>
                <div class="emsp-kpi-label">Net after wastage<x-emsp-info tip="Sales value minus wastage value for the period (sales − wastage at list price). Never shown below zero." /></div>
                <div class="emsp-kpi-value">₹{{ number_format($netAfterWastage, 2) }}</div>
                <div class="emsp-kpi-sub">sales − wastage value</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#c9963c"></span>
            <div>
                <div class="emsp-kpi-label">Wastage % of sales<x-emsp-info tip="Wastage value ÷ total sales value × 100 — the shrinkage ratio for this period." /></div>
                <div class="emsp-kpi-value">{{ number_format($wastagePct, 2) }}%</div>
                <div class="emsp-kpi-sub">shrinkage ratio</div>
            </div>
        </div>
    </div>

    <div style="margin-bottom:1.25rem">
        <x-filament::section heading="Per-shop P&L summary" description="Sales, wastage, net value after wastage and current stock value per shop." icon="heroicon-m-calculator">
            <div style="overflow-x:auto">
                <table class="emsp-table emsp-table-responsive">
                    <thead>
                        <tr>
                            <th>Shop</th>
                            <th class="num">Sales (₹)<x-emsp-info tip="Sales value per shop for the selected period." /></th>
                            <th class="num">Wastage (kg)<x-emsp-info tip="Kilograms lost to wastage, spoilage, damage and count decreases in the period." /></th>
                            <th class="num">Wastage (₹)<x-emsp-info tip="Wastage kilograms × the product list price." /></th>
                            <th class="num">Net after wastage (₹)<x-emsp-info tip="Sales value minus wastage value for the period." /></th>
                            <th class="num">Wastage %<x-emsp-info tip="Wastage value ÷ sales value × 100." /></th>
                            <th class="num">Stock value (₹)<x-emsp-info tip="Current stock × list price — as of now, not at period end." /></th>
                            <th class="num">Low items<x-emsp-info tip="Number of products currently below their reorder level at this shop (uses any shop-specific reorder override)." /></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($perShopRows as $row)
                            <tr>
                                <td data-label="Shop" style="font-weight:600">{{ $row['shop'] }}</td>
                                <td class="num" data-label="Sales">₹{{ number_format($row['sales'], 2) }}</td>
                                <td class="num" data-label="Wastage (kg)">{{ number_format($row['wastage_kg'], 3) }}</td>
                                <td class="num" data-label="Wastage (₹)">₹{{ number_format($row['wastage_value'], 2) }}</td>
                                <td class="num" data-label="Net after wastage" style="font-weight:700">₹{{ number_format($row['net'], 2) }}</td>
                                <td class="num" data-label="Wastage %">{{ number_format($row['wastage_pct'], 2) }}%</td>
                                <td class="num" data-label="Stock value">₹{{ number_format($row['stock_value'], 2) }}</td>
                                <td class="num" data-label="Low items">{{ $row['low_items'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="emsp-empty">No shop data for this period.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-filament::section>
    </div>

    @if (count($targetRows))
        <div style="margin-bottom:1.25rem">
            <x-filament::section heading="Monthly sales targets" description="Target vs actual sales for the month containing the period end, with run-rate projection." icon="heroicon-m-flag">
                <div style="overflow-x:auto">
                    <table class="emsp-table emsp-table-responsive">
                        <thead>
                            <tr>
                                <th>Shop</th>
                                <th>Month</th>
                                <th class="num">Target (₹)</th>
                                <th class="num">Actual (₹)</th>
                                <th>Achievement<x-emsp-info tip="Actual month sales ÷ target × 100, with a progress bar. Badge: Achieved ≥100%, Near target ≥80%, Below target &lt;80%." /></th>
                                <th class="num">Projected month-end (₹)<x-emsp-info tip="Run-rate projection: actual month-to-date ÷ days elapsed × days in the month." /></th>
                                <th class="num">Needed/day (₹)<x-emsp-info tip="Sales needed per remaining day to reach the target. Shows — when the target is already met." /></th>
                                <th>Status<x-emsp-info tip="Achieved (≥100% of target), Near target (≥80%), or Below target." /></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($targetRows as $row)
                                @php
                                    $ach = $row['achievement'];
                                    $badge = $ach >= 100 ? 'emsp-badge-success' : ($ach >= 80 ? 'emsp-badge-warning' : 'emsp-badge-danger');
                                    $label = $ach >= 100 ? 'Achieved' : ($ach >= 80 ? 'Near target' : 'Below target');
                                    $fill = $ach >= 100 ? 'emsp-bar-success' : ($ach >= 80 ? 'emsp-bar-warning' : 'emsp-bar-danger');
                                @endphp
                                <tr>
                                    <td data-label="Shop" style="font-weight:600">{{ $row['shop'] }}</td>
                                    <td data-label="Month">{{ $row['month'] }}</td>
                                    <td class="num" data-label="Target">₹{{ number_format($row['target'], 2) }}</td>
                                    <td class="num" data-label="Actual">₹{{ number_format($row['actual'], 2) }}</td>
                                    <td data-label="Achievement">
                                        <div style="font-weight:700">{{ number_format($ach, 1) }}%</div>
                                        <div class="emsp-bar"><div class="emsp-bar-fill {{ $fill }}" style="width: {{ min(100, max(0, $ach)) }}%"></div></div>
                                    </td>
                                    <td class="num" data-label="Projected month-end">
                                        ₹{{ number_format($row['projected'], 2) }}
                                        <div class="emsp-muted" style="font-size:.75rem">{{ number_format($row['projected_pct'], 1) }}% of target</div>
                                    </td>
                                    <td class="num" data-label="Needed/day">
                                        {{ $row['needed_per_day'] > 0 ? '₹'.number_format($row['needed_per_day'], 2) : '—' }}
                                        <div class="emsp-muted" style="font-size:.75rem">{{ $row['days_remaining'] }} day(s) left</div>
                                    </td>
                                    <td data-label="Status"><span class="emsp-badge {{ $badge }}">{{ $label }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-filament::section>
        </div>
    @endif

    <div style="margin-bottom:1.25rem">
        <x-filament::section heading="Shop performance" description="Bars compare sales value between shops for the selected period." icon="heroicon-m-building-storefront">
            <div style="overflow-x:auto">
                <table class="emsp-table emsp-table-responsive">
                    <thead>
                        <tr>
                            <th>Shop</th>
                            <th class="num">Kg sold<x-emsp-info tip="Kilograms sold at this shop in the selected period." /></th>
                            <th>Sales (₹)<x-emsp-info tip="Sales value at this shop in the selected period." /></th>
                            <th class="num">Avg rate (₹/kg)<x-emsp-info tip="Weighted average: sales value ÷ kg sold." /></th>
                            <th class="num">Entries<x-emsp-info tip="Number of daily-sale entries recorded for this shop in the period." /></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($shopRows as $index => $row)
                            @php $pct = round(($row['total_amount'] / $maxShopSales) * 100, 1); @endphp
                            <tr>
                                <td data-label="Shop" style="font-weight:600">
                                    {{ $row['shop'] }}
                                    @if ($index === 0 && $row['total_amount'] > 0)
                                        <span class="emsp-badge emsp-badge-info" style="margin-left:.35rem">Top</span>
                                    @endif
                                </td>
                                <td class="num" data-label="Kg sold">{{ number_format($row['total_kg'], 3) }}</td>
                                <td data-label="Sales">
                                    <div>₹{{ number_format($row['total_amount'], 2) }}</div>
                                    <div class="emsp-bar"><div class="emsp-bar-fill emsp-bar-primary" style="width: {{ $pct }}%"></div></div>
                                </td>
                                <td class="num" data-label="Avg rate">₹{{ number_format($row['avg_rate'], 2) }}</td>
                                <td class="num" data-label="Entries">{{ $row['entries'] }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="emsp-empty">No daily sales recorded in this period.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-filament::section>
    </div>

    <x-filament::section heading="Product breakdown" description="Which products drive sales in the selected scope." icon="heroicon-m-tag">
        <div style="overflow-x:auto">
            <table class="emsp-table emsp-table-responsive">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th class="num">Kg sold<x-emsp-info tip="Kilograms of this product sold in the selected period." /></th>
                        <th>Sales (₹)<x-emsp-info tip="Sales value of this product in the selected period." /></th>
                        <th class="num">Avg rate (₹/kg)<x-emsp-info tip="Weighted average: sales value ÷ kg sold for this product." /></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($productRows as $row)
                        @php $pct = round(($row['total_amount'] / $maxProductSales) * 100, 1); @endphp
                        <tr>
                            <td data-label="Product" style="font-weight:600">{{ $row['product'] }}</td>
                            <td class="num" data-label="Kg sold">{{ number_format($row['total_kg'], 3) }}</td>
                            <td data-label="Sales">
                                <div>₹{{ number_format($row['total_amount'], 2) }}</div>
                                <div class="emsp-bar"><div class="emsp-bar-fill emsp-bar-warning" style="width: {{ $pct }}%"></div></div>
                            </td>
                            <td class="num" data-label="Avg rate">₹{{ number_format($row['avg_rate'], 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="emsp-empty">No sales recorded in this period.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-filament::section>

    <div style="margin-top:1.25rem">
        <x-filament::section heading="Top customers" description="Named customers by sales value in the selected period (share is of all sales)." icon="heroicon-m-users">
            <div style="overflow-x:auto">
                <table class="emsp-table emsp-table-responsive">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th class="num">Entries<x-emsp-info tip="Number of daily-sale entries recorded under this customer name in the period." /></th>
                            <th class="num">Kg sold<x-emsp-info tip="Kilograms sold to this customer in the period." /></th>
                            <th class="num">Sales (₹)<x-emsp-info tip="Sales value for this customer in the period." /></th>
                            <th class="num">Avg rate (₹/kg)<x-emsp-info tip="Weighted average: sales value ÷ kg sold for this customer." /></th>
                            <th class="num">Share of sales<x-emsp-info tip="This customer's sales ÷ all sales in the period (including sales without a customer name)." /></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($customerRows as $row)
                            <tr>
                                <td data-label="Customer" style="font-weight:600">{{ $row['customer'] }}</td>
                                <td class="num" data-label="Entries">{{ $row['entries'] }}</td>
                                <td class="num" data-label="Kg sold">{{ number_format($row['kg'], 3) }}</td>
                                <td class="num" data-label="Sales">₹{{ number_format($row['amount'], 2) }}</td>
                                <td class="num" data-label="Avg rate">₹{{ number_format($row['avg_rate'], 2) }}</td>
                                <td class="num" data-label="Share of sales">{{ number_format($row['share'], 2) }}%</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="emsp-empty">No named customers in this period.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>
