<x-filament-panels::page>
    @include('filament.partials.ui-styles')

    <div class="emsp-card emsp-no-print" style="margin-bottom:1.25rem">
        <div class="emsp-filter-bar">
            @if (! $locked)
                <div class="emsp-field">
                    <label>Shop<x-emsp-info tip="Shop being counted. Admins can also choose Plant / Warehouse; managers are fixed to their own shop." /></label>
                    <select wire:model.live="selectedShop" class="emsp-input">
                        @foreach ($shopOptions as $id => $name)
                            <option value="{{ $id }}" @selected($selectedShop === (string) $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
            @else
                <div class="emsp-field">
                    <label>Shop<x-emsp-info tip="Shop being counted. Admins can also choose Plant / Warehouse; managers are fixed to their own shop." /></label>
                    <div class="emsp-input" style="display:flex;align-items:center">{{ $scopeLabel }}</div>
                </div>
            @endif
            <button type="button" class="emsp-btn emsp-btn-light" onclick="window.print()">Print count sheet<x-emsp-info tip="Print the product list with system stock and blank count boxes (plus Counted by / Verified by lines) to take to the floor." /></button>
            <div class="emsp-muted" style="font-size:.78rem;max-width:560px;line-height:1.5">
                Enter the physical count (kg) for the products you counted. Only rows with a count entered are adjusted; the difference posts as a stock-count adjustment. Print this sheet to count on the floor.
            </div>
        </div>
    </div>

    <x-filament::section :heading="'Physical stock count — '.$scopeLabel" description="System stock is live; type the counted quantity and post the differences." icon="heroicon-m-clipboard-document-check">
        <div class="emsp-muted" style="font-size:.78rem;margin-bottom:.5rem">Date: {{ now()->format('d M Y') }} · System stock snapshot</div>
        <div style="overflow-x:auto">
            <table class="emsp-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>SKU</th>
                        <th class="num">System stock<x-emsp-info tip="Current stock in the app before this count (from the stock ledger). Used as the starting point." /></th>
                        <th class="num">Physical count (kg)<x-emsp-info tip="Enter the quantity you actually counted, in kilograms. Leave a row blank to skip it — only rows with a count entered are adjusted." /></th>
                        <th class="num">Difference<x-emsp-info tip="Physical count minus system stock. Green (+) = extra stock found; red (−) = shortage. This is a preview until you press Post count adjustments." /></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $row)
                        @php
                            $val = $counts[$row['product_id']] ?? '';
                            $diff = ($val !== '' && $val !== null && is_numeric($val)) ? round((float) $val - (float) $row['balance'], 3) : null;
                        @endphp
                        <tr wire:key="count-{{ $row['product_id'] }}">
                            <td style="font-weight:600">{{ $row['product'] }}</td>
                            <td style="font-family:ui-monospace,monospace;font-size:.78rem;color:#6b7280">{{ $row['sku'] }}</td>
                            <td class="num">{{ number_format($row['balance'], 3) }} {{ $row['unit'] }}</td>
                            <td class="num">
                                <input type="number" step="0.001" min="0" wire:model.live.debounce.400ms="counts.{{ $row['product_id'] }}" class="emsp-input emsp-count-input" style="width:9rem;text-align:right" placeholder="—" />
                            </td>
                            <td class="num" style="font-weight:700;color:{{ $diff === null ? '#8a7a6a' : ($diff > 0 ? '#2f7d5b' : ($diff < 0 ? '#c0392b' : '#8a7a6a')) }}">
                                {{ $diff === null ? '—' : (($diff > 0 ? '+' : '').number_format($diff, 3)) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="emsp-empty">No products for this scope.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="emsp-print-only emsp-sign" style="justify-content:space-between">
            <div>
                <span>Counted by</span>
                <div class="emsp-sign-line"></div>
            </div>
            <div>
                <span>Verified by</span>
                <div class="emsp-sign-line"></div>
            </div>
        </div>

        <div class="emsp-no-print" style="display:flex;justify-content:flex-end;gap:.6rem;margin-top:1rem">
            <button type="button" wire:click="save" class="emsp-btn">Post count adjustments<x-emsp-info tip="Post the differences as stock-count adjustments (count increase / count decrease). Rows left blank are ignored. The system stock then updates to your physical count." /></button>
        </div>
    </x-filament::section>

    <div class="emsp-no-print" style="margin-top:1.25rem">
        <x-filament::section heading="Recent stock counts" description="Last 10 posted count adjustments for this scope." icon="heroicon-m-clock">
            <div style="overflow-x:auto">
                <table class="emsp-table emsp-table-responsive">
                    <thead>
                        <tr>
                            <th>Posted</th>
                            <th>Product</th>
                            <th>Adjustment<x-emsp-info tip="The difference that was posted: (+) count increase adds stock; (−) count decrease reduces stock. These also appear in Stock Adjustments." /></th>
                            <th>By</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($history as $row)
                            <tr>
                                <td data-label="Posted">{{ $row['date'] }}</td>
                                <td data-label="Product" style="font-weight:600">{{ $row['product'] }}</td>
                                <td data-label="Adjustment">
                                    <span class="emsp-badge {{ $row['type'] === 'count_increase' ? 'emsp-badge-success' : 'emsp-badge-neutral' }}">
                                        {{ $row['type'] === 'count_increase' ? '+' : '−' }}{{ number_format($row['quantity'], 3) }} kg
                                    </span>
                                </td>
                                <td data-label="By">{{ $row['by'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="emsp-empty">No stock counts posted yet for this scope.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>
