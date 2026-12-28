<x-filament-panels::page>
    @include('filament.partials.ui-styles')

    <div class="emsp-card" style="margin-bottom:1.25rem;display:flex;flex-wrap:wrap;gap:.75rem;align-items:center;justify-content:space-between">
        <div style="max-width:46rem">
            <div style="font-weight:700;color:#2a1a1b">Plant live animal stock</div>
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
            <span class="emsp-dot" style="background:#2f7d5b"></span>
            <div>
                <div class="emsp-kpi-label">Live animals<x-emsp-info tip="Animals still at the plant: animals received − animals cut − deadstock, across all animal lots." /></div>
                <div class="emsp-kpi-value">{{ number_format($totals['live']) }}</div>
                <div class="emsp-kpi-sub">across {{ $totals['lots'] }} animal lot(s)</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#c9963c"></span>
            <div>
                <div class="emsp-kpi-label">Still to cut<x-emsp-info tip="Animals still to be cut: the lot's 'Animals to be cut' plan minus animals already cut (never more than the animals still live)." /></div>
                <div class="emsp-kpi-value">{{ number_format($totals['left_to_cut']) }}</div>
                <div class="emsp-kpi-sub">left in the cutting plan</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#7a1e2b"></span>
            <div>
                <div class="emsp-kpi-label">Animals cut<x-emsp-info tip="Total animals cut so far — the sum of 'Animals cut' on all Cut Batches." /></div>
                <div class="emsp-kpi-value">{{ number_format($totals['cut']) }}</div>
                <div class="emsp-kpi-sub">from cutting records</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#c0392b"></span>
            <div>
                <div class="emsp-kpi-label">Deadstock<x-emsp-info tip="Animals that died at the plant before cutting, recorded under Livestock → Deadstock. These are removed from live animal stock." /></div>
                <div class="emsp-kpi-value">{{ number_format($totals['dead']) }}</div>
                <div class="emsp-kpi-sub">died before cutting</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#5e1620"></span>
            <div>
                <div class="emsp-kpi-label">Meat produced<x-emsp-info tip="Total kilograms produced from the cut animals — the sum of 'Quantity produced (kg)' on all Cut Batches." /></div>
                <div class="emsp-kpi-value">{{ number_format($totals['produced'], 3) }} kg</div>
                <div class="emsp-kpi-sub">from cut animals</div>
            </div>
        </div>
        <div class="emsp-kpi">
            <span class="emsp-dot" style="background:#386694"></span>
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
                            <th class="num">To cut (plan)</th>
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
        <div style="overflow-x:auto">
            <table class="emsp-table emsp-table-responsive">
                <thead>
                    <tr>
                        <th>Animal Lot</th>
                        <th>Species</th>
                        <th>Purpose</th>
                        <th>Cuts / parts (cutting plan)</th>
                        <th class="num">Animals</th>
                        <th class="num">To cut (plan)</th>
                        <th class="num">Cut</th>
                        <th class="num">Dead</th>
                        <th class="num">Live</th>
                        <th class="num">Planned (kg)</th>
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
                            <td data-label="Species">{{ $row['species'] }}</td>
                            <td data-label="Purpose" style="font-size:.76rem">{{ $row['purpose'] }}</td>
                            <td data-label="Cuts / parts" style="font-size:.78rem;max-width:16rem">{{ $row['parts'] }}</td>
                            <td class="num" data-label="Animals">{{ number_format($row['animals']) }}</td>
                            <td class="num" data-label="To cut">{{ number_format($row['to_cut']) }}</td>
                            <td class="num" data-label="Cut">{{ number_format($row['cut']) }}</td>
                            <td class="num" data-label="Dead">{{ number_format($row['dead']) }}</td>
                            <td class="num" data-label="Live">
                                <span class="emsp-badge {{ $row['live'] > 0 ? 'emsp-badge-success' : 'emsp-badge-neutral' }}">{{ number_format($row['live']) }}</span>
                            </td>
                            <td class="num" data-label="Planned (kg)">{{ number_format($row['planned'], 3) }}</td>
                            <td class="num" data-label="Produced (kg)">{{ number_format($row['produced'], 3) }}</td>
                            <td class="num" data-label="Yield %">{{ $row['yield'] !== null ? number_format($row['yield'], 1).'%' : '—' }}</td>
                            <td data-label="Status">
                                <span class="emsp-badge {{ match ($row['status_key']) {
                                    'live' => 'emsp-badge-success',
                                    'cut' => 'emsp-badge-neutral',
                                    'in_manufacturing' => 'emsp-badge-warning',
                                    'completed' => 'emsp-badge-success',
                                    'recalled' => 'emsp-badge-danger',
                                    default => 'emsp-badge-neutral',
                                } }}">{{ $row['status'] }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="13" class="emsp-empty">No animal lots yet — create an Animal Lot to add live animals to the plant.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-filament::section>
</x-filament-panels::page>
