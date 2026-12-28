<x-filament-panels::page>
    @include('filament.partials.ui-styles')

    <div class="emsp-kpi-grid">
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#c0392b"></span>
            <div>
                <div class="emsp-kpi-label">Expired<x-emsp-info tip="Remaining stock layers whose expiry date has already passed. Do not sell these — record wastage or follow your disposal process." /></div>
                <div class="emsp-kpi-value">{{ $summary['expired'] }}</div>
                <div class="emsp-kpi-sub">stock layers past expiry</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#c0392b"></span>
            <div>
                <div class="emsp-kpi-label">Expiring ≤ 3 days<x-emsp-info tip="Stock layers expiring within 3 days. Use these first; the Daily Sale form suggests 20–30% expiry discounts at these tiers." /></div>
                <div class="emsp-kpi-value">{{ $summary['d3'] }}</div>
                <div class="emsp-kpi-sub">use first</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#c9963c"></span>
            <div>
                <div class="emsp-kpi-label">Expiring ≤ 7 days<x-emsp-info tip="Stock layers expiring in 4–7 days. Plan to sell them first (FEFO), apply an expiry discount, or transfer them." /></div>
                <div class="emsp-kpi-value">{{ $summary['d7'] }}</div>
                <div class="emsp-kpi-sub">plan use / promotions</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#7a1e2b"></span>
            <div>
                <div class="emsp-kpi-label">Scope<x-emsp-info tip="The shop(s) included in this view. Managers see only their own shop; admin/plant see all shops and the plant." /></div>
                <div class="emsp-kpi-value" style="font-size:1rem">{{ $scopeLabel }}</div>
            </div>
        </div>
    </div>

    <div style="margin-bottom:1.25rem">
        <x-filament::section heading="Stock by expiry" description="Remaining stock layers (oldest expiry consumed first) expiring within 30 days or already expired." icon="heroicon-m-clock">
            <div style="overflow-x:auto">
                <table class="emsp-table emsp-table-responsive">
                    <thead>
                        <tr>
                            <th>Location</th>
                            <th>Product</th>
                            <th>Batch / lot<x-emsp-info tip="The batch or lot this stock layer belongs to. FEFO sales consume the oldest expiry first." /></th>
                            <th class="num">Remaining<x-emsp-info tip="Quantity still left in this stock layer after oldest-first (FEFO) consumption and adjustments." /></th>
                            <th>Expiry<x-emsp-info tip="Expiry date carried by this batch/lot. The earliest expiry is sold first." /></th>
                            <th>Days left<x-emsp-info tip="Days until expiry: red = expired or ≤3 days; amber = ≤7 days; green = later." /></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($stockRows as $row)
                            <tr>
                                <td data-label="Location">{{ $row['location'] }}</td>
                                <td data-label="Product" style="font-weight:600">{{ $row['product'] }}</td>
                                <td data-label="Batch / lot">{{ $row['batch'] }}</td>
                                <td class="num" data-label="Remaining">{{ number_format($row['remaining'], 3) }} {{ $row['unit'] }}</td>
                                <td data-label="Expiry">{{ \Carbon\Carbon::parse($row['expiry'])->format('d M Y') }}</td>
                                <td data-label="Days left">
                                    <span class="emsp-badge {{ $row['status'] === 'expired' ? 'emsp-badge-danger' : ($row['days'] <= 3 ? 'emsp-badge-danger' : ($row['status'] === 'soon' ? 'emsp-badge-warning' : 'emsp-badge-success')) }}">
                                        @if ($row['days'] < 0) Expired @elseif ($row['days'] === 0) Today @else {{ $row['days'] }}d @endif
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="emsp-empty">Nothing expiring in the next 30 days.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-filament::section>
    </div>

    @if (! $locked)
        <div>
            <x-filament::section heading="Animal lots & batches nearing expiry" description="Animal lots, cut batches and manufacturing batches expiring within 14 days." icon="heroicon-m-cube">
                <div style="overflow-x:auto">
                    <table class="emsp-table emsp-table-responsive">
                        <thead>
                            <tr>
                                <th>Type<x-emsp-info tip="Kind of record: an Animal lot, a Cut batch, or a Manufacturing batch." /></th>
                                <th>Code<x-emsp-info tip="Click the code to open that record." /></th>
                                <th>Details<x-emsp-info tip="Species and animal count for an animal lot, animal-lot code and cut/part for a cut batch, product for a manufacturing batch." /></th>
                                <th>Expiry</th>
                                <th>Days left</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($batchRows as $row)
                                <tr>
                                    <td data-label="Type">{{ $row['type'] }}</td>
                                    <td data-label="Code" style="font-weight:600"><a href="{{ $row['url'] }}" style="color:#7a1e2b;text-decoration:underline">{{ $row['code'] }}</a></td>
                                    <td data-label="Details">{{ $row['detail'] }}</td>
                                    <td data-label="Expiry">{{ \Carbon\Carbon::parse($row['expiry'])->format('d M Y') }}</td>
                                    <td data-label="Days left">
                                        <span class="emsp-badge {{ $row['days'] < 0 ? 'emsp-badge-danger' : ($row['days'] <= 3 ? 'emsp-badge-danger' : 'emsp-badge-warning') }}">
                                            @if ($row['days'] < 0) Expired @elseif ($row['days'] === 0) Today @else {{ $row['days'] }}d @endif
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="emsp-empty">No lots or batches expiring in the next 14 days.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-filament::section>
        </div>
    @endif
</x-filament-panels::page>
