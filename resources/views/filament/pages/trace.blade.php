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
        @if (! empty($stages))
            <section class="emsp-card" style="margin-bottom:1.25rem;padding:1rem 1.1rem" aria-label="Lineage journey">
                <div class="mb-2.5 flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
                    <h2 class="emsp-card-title">Lineage journey</h2>
                    <p class="emsp-muted text-[.72rem]">Select a stage with data to jump to its details below.</p>
                </div>

                <ol class="flex items-stretch gap-1 overflow-x-auto pb-1.5" style="scrollbar-width:thin" aria-label="Trace lineage stages">
                    @foreach ($stages as $stage)
                        <li class="flex shrink-0 items-center gap-1 sm:flex-1" style="min-width:9.25rem">
                            @if (! $loop->first)
                                <x-filament::icon icon="heroicon-m-chevron-right" class="h-4 w-4 shrink-0 text-[#c9b59f]" aria-hidden="true" />
                            @endif

                            @if ($stage['active'])
                                <a
                                    href="#{{ $stage['anchor'] }}"
                                    class="group flex min-w-0 flex-1 items-center gap-2.5 rounded-xl border border-[#e3d1bb] bg-white/85 px-2.5 py-2 no-underline shadow-sm transition duration-150 hover:-translate-y-0.5 hover:border-[#c9a15a] hover:bg-white hover:shadow focus:outline-none focus-visible:ring-2 focus-visible:ring-[#7a1e2b]/40"
                                    aria-label="Jump to {{ $stage['label'] }} details"
                                    data-emsp-tip="Jump to the {{ $stage['label'] }} details below."
                                >
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#f4e4e7] text-[#7a1e2b] transition duration-150 group-hover:bg-[#7a1e2b] group-hover:text-white">
                                        <x-filament::icon :icon="$stage['icon']" class="h-4 w-4" />
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block text-[.68rem] font-semibold leading-4 text-[#8a6a4f]">{{ $stage['label'] }}</span>
                                        <span class="block truncate font-mono text-[.78rem] font-semibold leading-5 text-[#2a1a1b]">{{ $stage['value'] }}</span>
                                        <span class="block truncate text-[.68rem] leading-4 text-[#8f7d6d]">{{ $stage['hint'] }}</span>
                                    </span>
                                </a>
                            @else
                                <div
                                    class="flex min-w-0 flex-1 items-center gap-2.5 rounded-xl border border-dashed border-[#e2d6c6] bg-[#fbf7f1]/70 px-2.5 py-2 opacity-80"
                                    aria-disabled="true"
                                    title="No data recorded at this stage"
                                >
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#f1e9df] text-[#b3a18d]">
                                        <x-filament::icon :icon="$stage['icon']" class="h-4 w-4" />
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block text-[.68rem] font-semibold leading-4 text-[#9c8b79]">{{ $stage['label'] }}</span>
                                        <span class="block font-mono text-[.78rem] font-semibold leading-5 text-[#b3a18d]">—</span>
                                        <span class="block truncate text-[.68rem] leading-4 text-[#b3a18d]">{{ $stage['hint'] }}</span>
                                    </span>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ol>

                <p class="emsp-muted mt-1 text-[.7rem] sm:hidden">Swipe sideways to see every stage.</p>

                @if (! empty($quickPrints))
                    <div class="emsp-no-print mt-3 flex flex-wrap items-center gap-1.5 border-t border-[#efe4d6] pt-3">
                        <span class="mr-1 inline-flex items-center gap-1.5 text-[.7rem] font-semibold text-[#8a6a4f]">
                            <x-filament::icon icon="heroicon-m-printer" class="h-3.5 w-3.5" />
                            Quick print labels
                        </span>
                        @foreach ($quickPrints as $print)
                            <a
                                href="{{ \App\Filament\Pages\LabelPage::getUrl(['code' => $print['code'], 'type' => $print['type']]) }}"
                                class="inline-flex items-center gap-1.5 rounded-lg border border-[#dcc9b1] bg-white/80 px-2.5 py-1.5 text-[.72rem] font-semibold leading-none text-[#6d1726] no-underline shadow-sm transition duration-150 hover:-translate-y-0.5 hover:border-[#c9a15a] hover:bg-white hover:text-[#52111d] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#7a1e2b]/35"
                                data-emsp-tip="Open the {{ $print['label'] }} QR label for {{ $print['code'] }} — preview it and print a sticker or A4 sheet."
                            >
                                <x-filament::icon icon="heroicon-m-qr-code" class="h-3.5 w-3.5" />
                                <span>{{ $print['short'] }} <span class="font-mono">{{ $print['code'] }}</span></span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif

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
            <div id="trace-upstream" style="margin-bottom:1.25rem">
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
            <div id="trace-processing" style="margin-bottom:1.25rem">
                <x-filament::section heading="Processing" description="Cutting and manufacturing batches derived from this record." icon="heroicon-m-scissors">
                    @if ($trace['processing']['cut_batches']->isNotEmpty())
                        <div id="trace-cut-batches">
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
                        </div>
                    @endif

                    @if ($trace['processing']['manufacturing_batches']->isNotEmpty())
                        <div id="trace-mfg-batches">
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
                        </div>
                    @endif
                </x-filament::section>
            </div>
        @endif

        <div id="trace-downstream" style="margin-bottom:1.25rem">
            <x-filament::section heading="Downstream (distribution & sales)" icon="heroicon-m-arrow-down-circle">
                @if ($trace['downstream']['distributions']->isNotEmpty())
                    <div id="trace-distributions">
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
                    </div>
                @endif

                @if ($trace['downstream']['orders']->isNotEmpty())
                    <div id="trace-orders">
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
                    </div>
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
        @php
            $demoExamples = $this->demoExamples();
        @endphp

        <div class="rounded-2xl border border-dashed border-[#d8c5ae] bg-[#fffdf8]/60 px-5 py-8 text-center">
            <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-[#f4e4e7] text-[#7a1e2b]">
                <x-filament::icon icon="heroicon-o-magnifying-glass-circle" class="h-5 w-5" />
            </div>
            <p class="mt-3 text-sm font-semibold text-[#3c2a26]">Trace a product's full journey</p>
            <p class="emsp-muted mx-auto mt-1 max-w-xl text-xs leading-relaxed">
                Enter a code above to follow it from its animal lot at our own plant, through cutting and manufacturing, to the shop and customer.
            </p>

            @if (! empty($demoExamples))
                <div class="mt-4 flex flex-wrap items-center justify-center gap-1.5">
                    <span class="emsp-muted mr-1 text-[.72rem]">Try a demo record:</span>
                    @foreach ($demoExamples as $example)
                        <button
                            type="button"
                            wire:click="traceExample('{{ $example['code'] }}')"
                            wire:loading.attr="disabled"
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#d8c5ae] bg-white/70 px-3 py-1.5 text-xs font-medium text-[#5c4534] shadow-sm transition duration-150 hover:-translate-y-0.5 hover:border-[#c9a15a] hover:bg-white hover:text-[#6d1726] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#7a1e2b]/35 disabled:cursor-wait disabled:opacity-60"
                            data-emsp-tip="Fill the trace box with {{ $example['code'] }} and trace it now."
                        >
                            <x-filament::icon :icon="$example['icon']" class="h-3.5 w-3.5 text-[#a58867]" />
                            <span class="font-mono font-semibold">{{ $example['code'] }}</span>
                            <span class="text-[.68rem] font-normal text-[#8b7566]">{{ $example['kind'] }}</span>
                        </button>
                    @endforeach
                </div>
            @endif
        </div>
    @endif
</x-filament-panels::page>
