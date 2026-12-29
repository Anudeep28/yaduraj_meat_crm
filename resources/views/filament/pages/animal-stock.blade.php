<x-filament-panels::page>
    <div class="emsp-card" style="margin-bottom:1.25rem;display:flex;flex-wrap:wrap;gap:.75rem;align-items:center;justify-content:space-between">
        <div style="max-width:46rem">
            <div class="emsp-card-title" style="color:#2a1a1b">Plant live animal stock</div>
            <div class="emsp-muted" style="font-size:.8rem;margin-top:.2rem;line-height:1.5">
                Live animals on hand = animals received − animals cut − deadstock. This updates automatically when you create
                an <strong>Animal Lot</strong>, record a <strong>Cut Batch</strong>, or record <strong>Deadstock</strong>.
            </div>
        </div>
        <div style="display:flex;gap:.55rem;flex-wrap:wrap">
            <a href="{{ \App\Filament\Resources\LotResource::getUrl('create') }}" class="emsp-btn">+ New animal lot</a>
            <a href="{{ \App\Filament\Resources\DeadstockResource::getUrl('create') }}" class="emsp-btn emsp-btn-light">Record deadstock</a>
        </div>
    </div>

    <div class="emsp-kpi-grid">
        <div class="emsp-kpi">
            <x-emsp-kpi-icon icon="heroicon-o-heart" tone="success" />
            <div>
                <div class="emsp-kpi-label">Live animals<x-emsp-info tip="Animals still at the plant: animals received − animals cut − deadstock, across all animal lots." /></div>
                <div class="emsp-kpi-value">{{ number_format($totals['live']) }}</div>
                <div class="emsp-kpi-sub">across {{ $totals['lots'] }} animal lot(s)</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <x-emsp-kpi-icon icon="heroicon-o-scissors" tone="warning" />
            <div>
                <div class="emsp-kpi-label">Still to cut<x-emsp-info tip="Live animals in animal lots whose purpose is 'For cutting'. Breeding / rearing lots are not counted." /></div>
                <div class="emsp-kpi-value">{{ number_format($totals['left_to_cut']) }}</div>
                <div class="emsp-kpi-sub">live animals for cutting</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <x-emsp-kpi-icon icon="heroicon-o-check-circle" tone="info" />
            <div>
                <div class="emsp-kpi-label">Animals cut<x-emsp-info tip="Total animals cut so far — the sum of 'Animals cut' on all Cut Batches." /></div>
                <div class="emsp-kpi-value">{{ number_format($totals['cut']) }}</div>
                <div class="emsp-kpi-sub">from cutting records</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <x-emsp-kpi-icon icon="heroicon-o-exclamation-triangle" tone="danger" />
            <div>
                <div class="emsp-kpi-label">Deadstock<x-emsp-info tip="Animals that died at the plant before cutting, recorded under Livestock → Deadstock. These are removed from live animal stock." /></div>
                <div class="emsp-kpi-value">{{ number_format($totals['dead']) }}</div>
                <div class="emsp-kpi-sub">died before cutting</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <x-emsp-kpi-icon icon="heroicon-o-cube" tone="info" />
            <div>
                <div class="emsp-kpi-label">Meat produced<x-emsp-info tip="Total kilograms produced from the cut animals — the sum of 'Quantity produced (kg)' on all Cut Batches." /></div>
                <div class="emsp-kpi-value">{{ number_format($totals['produced'], 3) }} kg</div>
                <div class="emsp-kpi-sub">from cut animals</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <x-emsp-kpi-icon icon="heroicon-o-presentation-chart-line" tone="info" />
            <div>
                <div class="emsp-kpi-label">Overall yield<x-emsp-info tip="Meat produced ÷ live weight × 100, using only animal lots that have produced meat (and have a live weight recorded)." /></div>
                <div class="emsp-kpi-value">{{ $totals['yield'] !== null ? number_format($totals['yield'], 1).'%' : '—' }}</div>
                <div class="emsp-kpi-sub">produced ÷ live weight</div>
            </div>
        </div>
    </div>

    <div style="margin-bottom:1.25rem">
        <x-filament::section heading="Live animals by species" description="Plant animal stock grouped by species." icon="heroicon-m-circle-stack">
            <div style="overflow-x:auto">
                <table class="emsp-table emsp-table-responsive">
                    <thead>
                        <tr>
                            <th>Species</th>
                            <th class="num">Animal lots</th>
                            <th class="num">Received</th>
                            <th class="num">To cut</th>
                            <th class="num">Cut</th>
                            <th class="num">Dead</th>
                            <th class="num">Live</th>
                            <th class="num">Produced (kg)</th>
                            <th class="num">Yield %<x-emsp-info tip="Meat produced ÷ live weight × 100. Shown only when the lot has produced meat." /></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($speciesRows as $row)
                            <tr>
                                <td data-label="Species" style="font-weight:600">{{ $row['species'] }}</td>
                                <td class="num" data-label="Animal lots">{{ $row['lots'] }}</td>
                                <td class="num" data-label="Received">{{ number_format($row['animals']) }}</td>
                                <td class="num" data-label="To cut">{{ number_format($row['to_cut']) }}</td>
                                <td class="num" data-label="Cut">{{ number_format($row['cut']) }}</td>
                                <td class="num" data-label="Dead">{{ number_format($row['dead']) }}</td>
                                <td class="num" data-label="Live"><strong>{{ number_format($row['live']) }}</strong></td>
                                <td class="num" data-label="Produced (kg)">{{ number_format($row['produced'], 3) }}</td>
                                <td class="num" data-label="Yield %">{{ $row['yield'] !== null ? number_format($row['yield'], 1).'%' : '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="emsp-empty">No animal lots yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-filament::section>
    </div>

    <x-filament::section heading="Animal stock by lot" description="Live animals, animals cut, deadstock and meat produced for each animal lot." icon="heroicon-m-identification">
        <div style="display:flex;flex-wrap:wrap;align-items:center;gap:.35rem .9rem;margin-bottom:.6rem;font-size:.75rem;color:#6b5441">
            <span style="font-weight:600;color:#2a1a1b">Stock mix key</span>
            <span style="display:inline-flex;align-items:center;gap:.3rem"><span aria-hidden="true" style="display:inline-block;width:.55rem;height:.55rem;border-radius:9999px;background:#2f7d5b"></span>Live</span>
            <span style="display:inline-flex;align-items:center;gap:.3rem"><span aria-hidden="true" style="display:inline-block;width:.55rem;height:.55rem;border-radius:9999px;background:#b08642"></span>Cut</span>
            <span style="display:inline-flex;align-items:center;gap:.3rem"><span aria-hidden="true" style="display:inline-block;width:.55rem;height:.55rem;border-radius:9999px;background:#c0392b"></span>Deadstock</span>
            <span class="emsp-muted" style="font-size:.72rem">Each bar splits the animals received for that lot.</span>
        </div>
        <div style="overflow-x:auto">
            <table class="emsp-table emsp-table-responsive">
                <thead>
                    <tr>
                        <th>Animal Lot</th>
                        <th>Actions</th>
                        <th>Species</th>
                        <th>Purpose</th>
                        <th>Cuts / parts produced</th>
                        <th class="num">Animals</th>
                        <th>Stock mix</th>
                        <th class="num">To cut</th>
                        <th class="num">Cut</th>
                        <th class="num">Dead</th>
                        <th class="num">Live</th>
                        <th class="num">Produced (kg)</th>
                        <th class="num">Yield %<x-emsp-info tip="Meat produced ÷ live weight × 100. Shown only when the lot has produced meat." /></th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $row)
                        <tr>
                            <td data-label="Animal Lot" style="font-weight:600;white-space:nowrap">
                                <a href="{{ \App\Filament\Resources\LotResource::getUrl('edit', ['record' => $row['id']]) }}" style="color:#7a1e2b;text-decoration:underline">{{ $row['code'] }}</a>
                            </td>
                            <td data-label="Actions">
                                <div style="display:flex;flex-wrap:wrap;gap:.35rem;justify-content:flex-start">
                                    @if ($row['live'] > 0)
                                        <a href="{{ \App\Filament\Resources\CutBatchResource::getUrl('create', ['lot_id' => $row['id']]) }}" class="emsp-btn" style="height:1.9rem;padding:0 .65rem;font-size:.75rem;white-space:nowrap" aria-label="Record a cut batch for animal lot {{ $row['code'] }}" data-emsp-tip="Record a cut batch for {{ $row['code'] }} — the lot is pre-filled and {{ number_format($row['live']) }} live animal(s) are available.">Cut</a>
                                        <a href="{{ \App\Filament\Resources\DeadstockResource::getUrl('create', ['lot_id' => $row['id']]) }}" class="emsp-btn emsp-btn-light" style="height:1.9rem;padding:0 .65rem;font-size:.75rem;white-space:nowrap" aria-label="Record deadstock for animal lot {{ $row['code'] }}" data-emsp-tip="Record deadstock for {{ $row['code'] }} — the lot is pre-filled and {{ number_format($row['live']) }} live animal(s) are available.">Deadstock</a>
                                    @else
                                        <span class="emsp-muted" style="font-size:.72rem;white-space:nowrap" data-emsp-tip="No live animals are left in this lot, so a cut batch or deadstock cannot be recorded.">No live stock</span>
                                    @endif
                                </div>
                            </td>
                            <td data-label="Species">{{ $row['species'] }}</td>
                            <td data-label="Purpose" style="font-size:.76rem">{{ $row['purpose'] }}</td>
                            <td data-label="Cuts / parts" style="font-size:.78rem;max-width:16rem">{{ $row['parts'] }}</td>
                            <td class="num" data-label="Animals">{{ number_format($row['animals']) }}</td>
                            <td data-label="Stock mix">
                                <div style="min-width:9rem;max-width:15rem">
                                    <div aria-hidden="true" style="display:flex;flex-wrap:wrap;gap:.1rem .55rem;font-size:.72rem;line-height:1.3;color:#4a3f36">
                                        <span style="display:inline-flex;align-items:center;gap:.25rem;white-space:nowrap"><span style="display:inline-block;width:.5rem;height:.5rem;border-radius:9999px;background:#2f7d5b"></span>Live <strong>{{ number_format($row['live']) }}</strong></span>
                                        <span style="display:inline-flex;align-items:center;gap:.25rem;white-space:nowrap"><span style="display:inline-block;width:.5rem;height:.5rem;border-radius:9999px;background:#b08642"></span>Cut <strong>{{ number_format($row['cut']) }}</strong></span>
                                        <span style="display:inline-flex;align-items:center;gap:.25rem;white-space:nowrap"><span style="display:inline-block;width:.5rem;height:.5rem;border-radius:9999px;background:#c0392b"></span>Deadstock <strong>{{ number_format($row['dead']) }}</strong></span>
                                    </div>
                                    <div role="img" tabindex="0" aria-label="{{ $row['mix_label'] }}" data-emsp-tip="{{ $row['mix_tip'] }}" style="display:flex;height:.5rem;margin-top:.3rem;border-radius:9999px;background:#efe6da;overflow:hidden;box-shadow:inset 0 0 0 1px rgba(136,102,66,.14)">
                                        @if ($row['live'] > 0)
                                            <span aria-hidden="true" style="width:{{ $row['live_pct'] }}%;background:#2f7d5b"></span>
                                        @endif
                                        @if ($row['cut'] > 0)
                                            <span aria-hidden="true" style="width:{{ $row['cut_pct'] }}%;background:#b08642"></span>
                                        @endif
                                        @if ($row['dead'] > 0)
                                            <span aria-hidden="true" style="width:{{ $row['dead_pct'] }}%;background:#c0392b"></span>
                                        @endif
                                    </div>
                                    @if ($row['stock_overflow'] > 0)
                                        <div style="font-size:.68rem;line-height:1.3;margin-top:.2rem;color:#8f241d" data-emsp-tip="Cut animals plus deadstock ({{ number_format($row['cut'] + $row['dead']) }}) exceed the {{ number_format($row['animals']) }} animals received for this lot by {{ number_format($row['stock_overflow']) }}. Check the lot's cut batches and deadstock records.">Recorded outcomes exceed received by {{ number_format($row['stock_overflow']) }}</div>
                                    @endif
                                </div>
                            </td>
                            <td class="num" data-label="To cut">{{ number_format($row['to_cut']) }}</td>
                            <td class="num" data-label="Cut">{{ number_format($row['cut']) }}</td>
                            <td class="num" data-label="Dead">{{ number_format($row['dead']) }}</td>
                            <td class="num" data-label="Live">
                                <span class="emsp-badge {{ $row['live'] > 0 ? 'emsp-badge-success' : 'emsp-badge-neutral' }}">{{ number_format($row['live']) }}</span>
                            </td>
                            <td class="num" data-label="Produced (kg)">{{ number_format($row['produced'], 3) }}</td>
                            <td class="num" data-label="Yield %">{{ $row['yield'] !== null ? number_format($row['yield'], 1).'%' : '—' }}</td>
                            <td data-label="Status">
                                <x-emsp-status-badge :color="$row['status_color']">{{ $row['status'] }}</x-emsp-status-badge>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="14" class="emsp-empty">No animal lots yet — create an Animal Lot to add live animals to the plant.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-filament::section>
</x-filament-panels::page>
