<x-filament-panels::page>
    @include('filament.partials.ui-styles')

    <div class="emsp-card emsp-no-print" style="margin-bottom:1.25rem">
        <form method="GET" action="{{ url()->current() }}" class="emsp-filter-bar">
            <div class="emsp-field">
                <label>Date<x-emsp-info tip="Pick the day to show the register for. Defaults to today." /></label>
                <input type="date" name="date" value="{{ $date }}" class="emsp-input" />
            </div>
            @if (! $locked)
                <div class="emsp-field">
                    <label>Shop<x-emsp-info tip="Choose one shop or all shops. Managers only see their own shop." /></label>
                    <select name="shop" class="emsp-input">
                        <option value="all" @selected($selectedShop === 'all')>All shops</option>
                        @foreach ($shopOptions as $id => $name)
                            <option value="{{ $id }}" @selected($selectedShop === (string) $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <button type="submit" class="emsp-btn">Show register<x-emsp-info tip="Load the register for the chosen date (and shop, for admins)." /></button>
            <button type="button" class="emsp-btn emsp-btn-light" onclick="window.print()">Print register<x-emsp-info tip="Print only the register sheet — menus, filters and buttons are hidden. Includes totals and Prepared / Verified lines." /></button>
            <a href="{{ route('exports.register', array_filter(['date' => $date, 'shop' => $locked ? null : $selectedShop])) }}" class="emsp-btn emsp-btn-light">Export CSV<x-emsp-info tip="Download this day's register as a CSV file — includes Batch (FEFO) and Expiry columns." /></a>
        </form>
    </div>

    <div class="emsp-register">
        <div class="emsp-register-head">
            <div>
                <div class="emsp-register-brand">English Meat Shop</div>
                <div class="emsp-register-title">Daily Sales Register</div>
            </div>
            <div style="text-align:right;font-size:.85rem;line-height:1.7">
                <div><strong>Date:</strong> {{ \Carbon\Carbon::parse($date)->format('d M Y') }}</div>
                <div><strong>Shop:</strong> {{ $scopeLabel }}</div>
                <div class="emsp-muted" style="font-size:.75rem">Generated {{ $generatedAt }}</div>
            </div>
        </div>

        <table class="emsp-table">
            <thead>
                <tr>
                    @if (! $locked)
                        <th>Shop</th>
                    @endif
                    <th>Product</th>
                    <th>Batch<x-emsp-info tip="Batch/lot consumed by this sale (FEFO — oldest expiry first). From the split stock ledger." /></th>
                    <th>Expiry<x-emsp-info tip="Expiry date of the batch consumed by this sale." /></th>
                    <th class="num">Qty (kg)</th>
                    <th class="num">Rate (₹/kg)</th>
                    <th class="num">Amount (₹)</th>
                    <th>Payment</th>
                    <th>Customer</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr>
                        @if (! $locked)
                            <td>{{ $row['store'] }}</td>
                        @endif
                        <td style="font-weight:600">{{ $row['product'] }}</td>
                        <td>{{ $row['batch'] ?? '—' }}</td>
                        <td>{{ $row['expiry'] ?? '—' }}</td>
                        <td class="num">{{ number_format($row['quantity_kg'], 3) }}</td>
                        <td class="num">{{ number_format($row['rate_per_kg'], 2) }}</td>
                        <td class="num">{{ number_format($row['amount'], 2) }}</td>
                        <td>{{ $row['payment_mode'] ?? '—' }}</td>
                        <td>{{ $row['customer_name'] ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $locked ? 8 : 9 }}" class="emsp-empty">No sales recorded on this date.</td>
                    </tr>
                @endforelse
            </tbody>
            @if (count($rows))
                <tfoot>
                    <tr>
                        <td colspan="{{ $locked ? 1 : 2 }}" style="font-weight:700;padding-top:.7rem;border-top:2px solid #7a1e2b">Total</td>
                        <td style="border-top:2px solid #7a1e2b"></td>
                        <td style="border-top:2px solid #7a1e2b"></td>
                        <td class="num" style="font-weight:700;padding-top:.7rem;border-top:2px solid #7a1e2b">{{ number_format($totals['kg'], 3) }}</td>
                        <td style="border-top:2px solid #7a1e2b"></td>
                        <td class="num" style="font-weight:700;padding-top:.7rem;border-top:2px solid #7a1e2b">₹{{ number_format($totals['amount'], 2) }}</td>
                        <td style="border-top:2px solid #7a1e2b"></td>
                        <td style="border-top:2px solid #7a1e2b"></td>
                    </tr>
                </tfoot>
            @endif
        </table>

        <div class="emsp-sign">
            <div>
                <span>Prepared by</span>
                <div class="emsp-sign-line"></div>
            </div>
            <div>
                <span>Verified by</span>
                <div class="emsp-sign-line"></div>
            </div>
        </div>
    </div>
</x-filament-panels::page>
