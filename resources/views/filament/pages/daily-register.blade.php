<x-filament-panels::page>
    <div class="emsp-card emsp-no-print" style="margin-bottom:1.25rem">
        <form method="GET" action="{{ url()->current() }}" class="emsp-filter-bar">
            <div class="emsp-field">
                <label>Date</label>
                <input type="date" name="date" value="{{ $date }}" class="emsp-input" data-emsp-tip="Pick the day to show the register for. Defaults to today." />
            </div>
            @if (! $locked)
                <div class="emsp-field">
                    <label>Shop</label>
                    <select name="shop" class="emsp-input" data-emsp-tip="Choose one shop or all shops. Managers only see their own shop.">
                        <option value="all" @selected($selectedShop === 'all')>All shops</option>
                        @foreach ($shopOptions as $id => $name)
                            <option value="{{ $id }}" @selected($selectedShop === (string) $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <button type="submit" class="emsp-btn" data-emsp-tip="Load the register for the chosen date (and shop, for admins).">Show register</button>
            <button type="button" class="emsp-btn emsp-btn-light" onclick="window.print()" data-emsp-tip="Print only the register sheet — menus, filters and buttons are hidden. Includes totals and Prepared / Verified lines.">Print register</button>
            <a href="{{ route('exports.register', array_filter(['date' => $date, 'shop' => $locked ? null : $selectedShop])) }}" class="emsp-btn emsp-btn-light" data-emsp-tip="Download this day's register as a CSV file — includes Batch (FEFO) and Expiry columns.">Export CSV</a>
        </form>
    </div>

    <div class="emsp-register">
        <div class="emsp-register-head" style="-webkit-print-color-adjust:exact;print-color-adjust:exact">
            <div style="display:flex;align-items:center;gap:.75rem;min-width:0">
                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="English Meat Shop emblem"
                    width="390"
                    height="384"
                    decoding="async"
                    style="display:block;flex:none;width:auto;height:3.25rem;object-fit:contain"
                >
                <div>
                    <div class="emsp-register-brand">English Meat Shop</div>
                    <div class="emsp-register-title">Daily Sales Register</div>
                </div>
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

        <div class="emsp-payment-summary" style="margin-top:1.25rem;padding:.75rem .85rem;border:1px solid #eadfd2;border-radius:.65rem;background:#fffaf3;-webkit-print-color-adjust:exact;print-color-adjust:exact;break-inside:avoid;page-break-inside:avoid">
            <div style="display:flex;flex-wrap:wrap;align-items:baseline;justify-content:space-between;gap:.35rem .75rem;margin-bottom:.55rem">
                <div style="font-size:.72rem;font-weight:700;letter-spacing:.09em;text-transform:uppercase;color:#7a1e2b">Payment Mode Summary</div>
                <div class="emsp-muted" style="font-size:.72rem">{{ count($rows) }} {{ count($rows) === 1 ? 'sale' : 'sales' }} · total ₹{{ number_format($totals['amount'], 2) }}</div>
            </div>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(7.75rem,1fr));gap:.5rem">
                @foreach ($paymentSummary as $mode)
                    <div style="border:1px solid #eadfd2;border-radius:.55rem;padding:.5rem .6rem;background:#fff;break-inside:avoid;page-break-inside:avoid;-webkit-print-color-adjust:exact;print-color-adjust:exact">
                        <div style="display:flex;align-items:baseline;justify-content:space-between;gap:.35rem">
                            <span style="font-size:.68rem;font-weight:700;letter-spacing:.07em;text-transform:uppercase;color:#8a6a4f">{{ $mode['label'] }}</span>
                            <span class="emsp-muted" style="font-size:.66rem;white-space:nowrap">{{ $mode['count'] }} {{ $mode['count'] === 1 ? 'entry' : 'entries' }}</span>
                        </div>
                        <div style="margin-top:.15rem;font-size:1rem;font-weight:700;line-height:1.25;color:#3a1a1f;font-variant-numeric:tabular-nums;white-space:nowrap">₹{{ number_format($mode['amount'], 2) }}</div>
                        <div class="emsp-muted" style="font-size:.66rem;font-variant-numeric:tabular-nums">{{ number_format($mode['kg'], 3) }} kg</div>
                    </div>
                @endforeach
            </div>
            @isset($paymentSummary['other'])
                <div class="emsp-muted" style="margin-top:.45rem;font-size:.66rem;line-height:1.45">Other covers sales with no payment mode or an unrecognised mode, so every rupee in the table total is accounted for.</div>
            @endisset
        </div>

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
