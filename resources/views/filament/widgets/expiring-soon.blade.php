<x-filament-widgets::widget>
    <div class="emsp-card" style="padding:1rem 1.25rem">
        <div style="display:flex;justify-content:space-between;gap:1rem;flex-wrap:wrap;align-items:center;margin-bottom:.6rem">
            <div>
                <div class="emsp-card-title" style="font-size:.95rem;color:#2a1a1b">Expiring within 7 days</div>
                <div class="emsp-muted" style="font-size:.78rem">Lots, cut batches and manufacturing batches · {{ count($items) }} item(s)</div>
            </div>
            <a href="{{ $this->getTrackerUrl() }}" class="emsp-btn emsp-btn-light" style="height:2rem;padding:0 .7rem;font-size:.75rem">Open expiry tracker</a>
        </div>

        @if (count($items))
            <div style="overflow-x:auto">
                <table class="emsp-table">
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
                        @foreach ($items as $item)
                            <tr>
                                <td>{{ $item['type'] }}</td>
                                <td style="font-weight:600"><a href="{{ $item['url'] }}" style="color:#7a1e2b;text-decoration:underline">{{ $item['code'] }}</a></td>
                                <td>{{ $item['detail'] }}</td>
                                <td>{{ \Carbon\Carbon::parse($item['expiry'])->format('d M Y') }}</td>
                                <td>
                                    <span class="emsp-badge {{ $item['days'] < 0 ? 'emsp-badge-danger' : ($item['days'] <= 3 ? 'emsp-badge-danger' : 'emsp-badge-warning') }}">
                                        @if ($item['days'] < 0) Expired @elseif ($item['days'] === 0) Today @else {{ $item['days'] }}d @endif
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="emsp-empty">Nothing expiring within 7 days.</div>
        @endif
    </div>
</x-filament-widgets::widget>
