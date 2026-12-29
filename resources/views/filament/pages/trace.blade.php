<x-filament-panels::page>
    <div class="emsp-card" style="margin-bottom:1.25rem">
        <form wire:submit="search" class="emsp-filter-bar">
            <div style="flex:1;min-width:260px">{{ $this->form }}</div>
            <button type="submit" class="emsp-btn" data-emsp-tip="Search the full chain for this code: own animal lot → cut → manufacturing → distribution → orders/sales. Try LOT-DEMO-01, CUT-DEMO-01, MFG-DEMO-01, ORD-DEMO-01 or PORK-MINCE.">Search</button>
        </form>
        <div class="emsp-muted" style="font-size:.78rem;margin-top:.5rem">
            Enter an animal lot, cut batch, manufacturing batch, order number or SKU — e.g. <code>LOT-DEMO-01</code> or <code>ORD-DEMO-01</code>.
        </div>
    </div>

    @if ($error)
        <div class="emsp-badge emsp-badge-danger" style="display:block;padding:.65rem .9rem;border-radius:.5rem;margin-bottom:1rem;white-space:normal">{{ $error }}</div>
    @endif

    @if ($trace)
        <div class="emsp-kpi-grid">
            <div class="emsp-kpi">
                <x-emsp-kpi-icon icon="heroicon-o-document-magnifying-glass" tone="info" />
                <div>
                    <div class="emsp-kpi-label">Trace result</div>
                    <div class="emsp-kpi-value" style="font-size:1.05rem">{{ $trace['type'] }}</div>
                    <div class="emsp-kpi-sub" style="font-family:ui-monospace,monospace">{{ $trace['code'] }}</div>
                </div>
            </div>
            <div class="emsp-kpi">
                <x-emsp-kpi-icon icon="heroicon-o-arrow-up-circle" tone="success" />
                <div>
                    <div class="emsp-kpi-label">Upstream</div>
                    <div class="emsp-kpi-value">{{ count($trace['upstream']) }}</div>
                    <div class="emsp-kpi-sub">origin / own plant</div>
                </div>
            </div>
            <div class="emsp-kpi">
                <x-emsp-kpi-icon icon="heroicon-o-scissors" tone="warning" />
                <div>
                    <div class="emsp-kpi-label">Processing</div>
                    <div class="emsp-kpi-value">{{ $trace['processing']['cut_batches']->count() + $trace['processing']['manufacturing_batches']->count() }}</div>
                    <div class="emsp-kpi-sub">cut + manufacturing batches</div>
                </div>
            </div>
            <div class="emsp-kpi">
                <x-emsp-kpi-icon icon="heroicon-o-arrow-down-circle" tone="info" />
                <div>
                    <div class="emsp-kpi-label">Downstream</div>
                    <div class="emsp-kpi-value">{{ $trace['downstream']['distributions']->count() + $trace['downstream']['orders']->count() }}</div>
                    <div class="emsp-kpi-sub">distributions + orders</div>
                </div>
            </div>
        </div>

        @if (! empty($trace['upstream']))
            <div style="margin-bottom:1.25rem">
                <x-filament::section heading="Upstream (origin)" icon="heroicon-m-arrow-up-circle">
                    <table class="emsp-table">
                        <thead>
                            <tr><th>Stage</th><th>Name / Code</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($trace['upstream'] as $u)
                                <tr>
                                    <td style="font-weight:600">{{ $u['label'] }}</td>
                                    <td>
                                        {{ $u['name'] ?? '—' }}
                                        @if (! empty($u['code']))
                                            <span style="font-family:ui-monospace,monospace;font-size:.78rem;color:#6b7280;margin-left:.4rem">{{ $u['code'] }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </x-filament::section>
            </div>
        @endif

        @if ($trace['processing']['cut_batches']->isNotEmpty() || $trace['processing']['manufacturing_batches']->isNotEmpty())
            <div style="margin-bottom:1.25rem">
                <x-filament::section heading="Processing" description="Cutting and manufacturing batches derived from this record." icon="heroicon-m-scissors">
                    @if ($trace['processing']['cut_batches']->isNotEmpty())
                        <table class="emsp-table" style="margin-bottom:1rem">
                            <thead>
                                <tr><th>Cut batch</th><th>Butchering / cuts</th><th class="num">Qty (kg)</th><th>Cut at</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($trace['processing']['cut_batches'] as $cut)
                                    <tr>
                                        <td style="font-family:ui-monospace,monospace;font-size:.78rem">{{ $cut->code }}</td>
                                        <td>{{ $cut->cutSummary(false) }}</td>
                                        <td class="num">{{ number_format((float) $cut->quantity_kg, 3) }}</td>
                                        <td>{{ $cut->cut_at?->format('Y-m-d H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif

                    @if ($trace['processing']['manufacturing_batches']->isNotEmpty())
                        <table class="emsp-table">
                            <thead>
                                <tr><th>Manufacturing batch</th><th>Product</th><th class="num">Qty</th><th>Produced at</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($trace['processing']['manufacturing_batches'] as $mfg)
                                    <tr>
                                        <td style="font-family:ui-monospace,monospace;font-size:.78rem">{{ $mfg->code }}</td>
                                        <td>{{ $mfg->product?->name ?? '—' }}</td>
                                        <td class="num">{{ $mfg->quantity }} {{ $mfg->unit }}</td>
                                        <td>{{ $mfg->produced_at?->format('Y-m-d H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </x-filament::section>
            </div>
        @endif

        <div style="margin-bottom:1.25rem">
            <x-filament::section heading="Downstream (distribution & sales)" icon="heroicon-m-arrow-down-circle">
                @if ($trace['downstream']['distributions']->isNotEmpty())
                    <table class="emsp-table" style="margin-bottom:1rem">
                        <thead>
                            <tr><th>Distribution</th><th>To store</th><th>Status</th><th>Dispatched</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($trace['downstream']['distributions'] as $d)
                                <tr>
                                    <td style="font-family:ui-monospace,monospace;font-size:.78rem">{{ $d->code }}</td>
                                    <td>{{ $d->toStore?->name ?? '—' }}</td>
                                    <td><x-emsp-status-badge :color="$d->statusColor()">{{ $d->status }}</x-emsp-status-badge></td>
                                    <td>{{ $d->dispatched_at?->format('Y-m-d H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif

                @if ($trace['downstream']['orders']->isNotEmpty())
                    <table class="emsp-table">
                        <thead>
                            <tr><th>Order</th><th>Store</th><th>Customer</th><th>Status</th><th class="num">Total</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($trace['downstream']['orders'] as $o)
                                <tr>
                                    <td style="font-family:ui-monospace,monospace;font-size:.78rem">{{ $o->order_number }}</td>
                                    <td>{{ $o->store?->name ?? '—' }}</td>
                                    <td>{{ $o->customer?->name ?? 'Walk-in' }}</td>
                                    <td><x-emsp-status-badge :color="$o->statusColor()">{{ $o->status }}</x-emsp-status-badge></td>
                                    <td class="num">₹{{ number_format((float) $o->total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif

                @if ($trace['downstream']['distributions']->isEmpty() && $trace['downstream']['orders']->isEmpty())
                    <div class="emsp-empty">No downstream distribution or sales recorded.</div>
                @endif
            </x-filament::section>
        </div>

        @if (isset($trace['items']) && $trace['items']->isNotEmpty())
            <x-filament::section heading="Order items & lineage" icon="heroicon-m-list-bullet">
                <div style="overflow-x:auto">
                    <table class="emsp-table">
                        <thead>
                            <tr><th>Product</th><th class="num">Qty</th><th>Animal Lot</th><th>Cut batch</th><th>Mfg batch</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($trace['items'] as $item)
                                <tr>
                                    <td style="font-weight:600">{{ $item->product?->name ?? '—' }}</td>
                                    <td class="num">{{ $item->quantity }} {{ $item->unit }}</td>
                                    <td style="font-family:ui-monospace,monospace;font-size:.78rem">{{ $item->lot?->code ?? '—' }}</td>
                                    <td style="font-family:ui-monospace,monospace;font-size:.78rem">{{ $item->cutBatch?->code ?? '—' }}</td>
                                    <td style="font-family:ui-monospace,monospace;font-size:.78rem">{{ $item->manufacturingBatch?->code ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-filament::section>
        @endif
    @else
        <div class="emsp-card emsp-empty">
            Enter a code above to trace a product's full journey — from its animal lot at our own plant to the shop and customer.
        </div>
    @endif
</x-filament-panels::page>
