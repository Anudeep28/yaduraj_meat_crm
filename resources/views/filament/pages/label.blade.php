<x-filament-panels::page>
    @include('filament.partials.ui-styles')

    @if ($code)
        <div class="emsp-card" style="max-width:22rem;margin:0 auto;text-align:center;padding:1.75rem">
            <div class="emsp-kpi-label">{{ $label }}</div>

            @if ($qr)
                <div style="margin:1.1rem 0">
                    <img src="{{ $qr }}" alt="QR code for {{ $code }}" style="width:14rem;height:14rem;margin:0 auto" />
                </div>
            @endif

            <div style="font-family:ui-monospace,monospace;font-size:1.15rem;font-weight:700;letter-spacing:.08em">{{ $code }}</div>

            @if ($itemName)
                <div style="font-size:.85rem;color:#4a3f36;margin-top:.3rem">{{ $itemName }}</div>
            @endif

            @if ($expiry)
                <div style="margin-top:.4rem;font-size:.85rem">
                    <span class="emsp-kpi-label" style="font-size:.65rem">Expiry</span>
                    <div style="font-weight:700;color:{{ \Carbon\Carbon::parse($expiry)->isPast() ? '#c0392b' : '#2a1a1b' }}">{{ \Carbon\Carbon::parse($expiry)->format('d M Y') }}</div>
                </div>
            @endif

            <div style="margin-top:1.25rem">
                <button type="button" class="emsp-btn" onclick="window.print()">Print label<x-emsp-info tip="Print this QR label with the code, item name and expiry date. Scanning the QR or entering the code in Trace shows the full journey." /></button>
            </div>

            <div class="emsp-muted" style="font-size:.75rem;margin-top:.9rem">Scan to trace this batch in the app.</div>
        </div>
    @else
        <div class="emsp-card emsp-empty">No code provided. Open a label from a lot, cut batch, or manufacturing batch record.</div>
    @endif
</x-filament-panels::page>
