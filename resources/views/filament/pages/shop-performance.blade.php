<x-filament-panels::page>
    @include('filament.partials.ui-styles')

    <div class="emsp-card" style="margin-bottom:1.25rem">
        <form method="GET" action="{{ url()->current() }}" class="emsp-filter-bar">
            <div class="emsp-field">
                <label>From</label>
                <input type="date" name="from" value="{{ $periodFrom }}" class="emsp-input" />
            </div>
            <div class="emsp-field">
                <label>To</label>
                <input type="date" name="to" value="{{ $periodTo }}" class="emsp-input" />
            </div>
            @if (! $locked)
                <div class="emsp-field">
                    <label>Shop</label>
                    <select name="store_id" class="emsp-input">
                        <option value="">All shops</option>
                        @foreach ($storeOptions as $id => $name)
                            <option value="{{ $id }}" @selected($selectedStoreId == $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <button type="submit" class="emsp-btn">Apply</button>
            <a href="{{ route('exports.sales', array_filter(['from' => $periodFrom, 'to' => $periodTo, 'store_id' => $locked ? null : $selectedStoreId])) }}" class="emsp-btn emsp-btn-light">Export CSV</a>
            <a href="{{ route('exports.workbook', array_filter(['from' => $periodFrom, 'to' => $periodTo, 'store_id' => $locked ? null : $selectedStoreId])) }}" class="emsp-btn emsp-btn-light">Excel report</a>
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
                <div class="emsp-kpi-label">Total sold</div>
                <div class="emsp-kpi-value">{{ number_format($totals['kg'], 3) }} kg</div>
                <div class="emsp-kpi-sub">{{ $periodFrom }} → {{ $periodTo }}</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#c9963c"></span>
            <div>
                <div class="emsp-kpi-label">Total sales</div>
                <div class="emsp-kpi-value">₹{{ number_format($totals['amount'], 2) }}</div>
                <div class="emsp-kpi-sub">All selected shops</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#2f7d5b"></span>
            <div>
                <div class="emsp-kpi-label">Average rate</div>
                <div class="emsp-kpi-value">₹{{ number_format($totals['avg_rate'], 2) }}/kg</div>
                <div class="emsp-kpi-sub">Weighted by kg sold</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#5e1620"></span>
            <div>
                <div class="emsp-kpi-label">Top shop</div>
                <div class="emsp-kpi-value" style="font-size:.95rem">{{ $topShop }}</div>
                <div class="emsp-kpi-sub">by sales value</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#c0392b"></span>
            <div>
                <div class="emsp-kpi-label">Wastage (kg)</div>
                <div class="emsp-kpi-value">{{ number_format($wastage['kg'], 3) }} kg</div>
                <div class="emsp-kpi-sub">wastage · spoilage · damage</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#8f241d"></span>
            <div>
                <div class="emsp-kpi-label">Wastage value</div>
                <div class="emsp-kpi-value">₹{{ number_format($wastage['value'], 2) }}</div>
                <div class="emsp-kpi-sub">at list price</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#2f7d5b"></span>
            <div>
                <div class="emsp-kpi-label">Net after wastage</div>
                <div class="emsp-kpi-value">₹{{ number_format($netAfterWastage, 2) }}</div>
                <div class="emsp-kpi-sub">sales − wastage value</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#c9963c"></span>
            <div>
                <div class="emsp-kpi-label">Wastage % of sales</div>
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
                            <th class="num">Sales (₹)</th>
                            <th class="num">Wastage (kg)</th>
                            <th class="num">Wastage (₹)</th>
                            <th class="num">Net after wastage (₹)</th>
                            <th class="num">Wastage %</th>
                            <th class="num">Stock value (₹)</th>
                            <th class="num">Low items</th>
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
                                <th>Achievement</th>
                                <th class="num">Projected month-end (₹)</th>
                                <th class="num">Needed/day (₹)</th>
                                <th>Status</th>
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
                                        <div class="emsp-muted" style="font-size:.7rem">{{ number_format($row['projected_pct'], 1) }}% of target</div>
                                    </td>
                                    <td class="num" data-label="Needed/day">
                                        {{ $row['needed_per_day'] > 0 ? '₹'.number_format($row['needed_per_day'], 2) : '—' }}
                                        <div class="emsp-muted" style="font-size:.7rem">{{ $row['days_remaining'] }} day(s) left</div>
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
                            <th class="num">Kg sold</th>
                            <th>Sales (₹)</th>
                            <th class="num">Avg rate (₹/kg)</th>
                            <th class="num">Entries</th>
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
                        <th class="num">Kg sold</th>
                        <th>Sales (₹)</th>
                        <th class="num">Avg rate (₹/kg)</th>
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
                            <th class="num">Entries</th>
                            <th class="num">Kg sold</th>
                            <th class="num">Sales (₹)</th>
                            <th class="num">Avg rate (₹/kg)</th>
                            <th class="num">Share of sales</th>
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
