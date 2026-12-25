<x-filament-panels::page>
    @include('filament.partials.ui-styles')

    <div class="emsp-kpi-grid">
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#c0392b"></span>
            <div>
                <div class="emsp-kpi-label">Expired</div>
                <div class="emsp-kpi-value">{{ $summary['expired'] }}</div>
                <div class="emsp-kpi-sub">stock layers past expiry</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#c0392b"></span>
            <div>
                <div class="emsp-kpi-label">Expiring ≤ 3 days</div>
                <div class="emsp-kpi-value">{{ $summary['d3'] }}</div>
                <div class="emsp-kpi-sub">use first</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#c9963c"></span>
            <div>
                <div class="emsp-kpi-label">Expiring ≤ 7 days</div>
                <div class="emsp-kpi-value">{{ $summary['d7'] }}</div>
                <div class="emsp-kpi-sub">plan use / promotions</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#7a1e2b"></span>
            <div>
                <div class="emsp-kpi-label">Scope</div>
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
                            <th>Batch / lot</th>
                            <th class="num">Remaining</th>
                            <th>Expiry</th>
                            <th>Days left</th>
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
            <x-filament::section heading="Lots & batches nearing expiry" description="Lots, cut batches and manufacturing batches expiring within 14 days." icon="heroicon-m-cube">
                <div style="overflow-x:auto">
                    <table class="emsp-table emsp-table-responsive">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Code</th>
                                <th>Details</th>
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
