<?php

namespace App\Filament\Pages;

use App\Filament\Resources\CutBatchResource;
use App\Filament\Resources\LotResource;
use App\Filament\Resources\ManufacturingBatchResource;
use App\Models\CutBatch;
use App\Models\Lot;
use App\Models\ManufacturingBatch;
use App\Models\Order;
use App\Models\Product;
use App\Services\TraceService;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Pages\Page;

class TracePage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-magnifying-glass-circle';

    protected static ?string $navigationGroup = 'Traceability';

    protected static ?string $navigationLabel = 'Trace';

    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.pages.trace';

    public function getTitle(): string
    {
        return 'Trace';
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['admin', 'plant-manager', 'shop-manager']) ?? false;
    }

    public ?array $data = [];

    public ?array $trace = null;

    public ?string $error = null;

    /**
     * Lineage stepper chips derived from the current trace result.
     *
     * @var array<int, array<string, mixed>>
     */
    public array $stages = [];

    /**
     * Label page shortcuts for the traceable records in the current result.
     *
     * @var array<int, array<string, string>>
     */
    public array $quickPrints = [];

    public function mount(): void
    {
        $query = request()->query('q');
        $query = is_string($query) ? trim($query) : '';

        // Deep links from the resource tables carry ?q=CODE — prefill the box
        // and run the trace straight away so the arriving page already shows
        // the full lineage.
        $this->form->fill($query !== '' ? ['query' => $query] : []);

        if ($query !== '') {
            $this->runTrace($query);
        }
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('query')
                    ->label('Animal lot / cut / manufacturing code, order number, or SKU')
                    ->placeholder('e.g. LOT2412230001')
                    ->required(),
            ])
            ->statePath('data')
            ->columns(1);
    }

    public function search(): void
    {
        $query = $this->data['query'] ?? '';

        $this->runTrace(is_string($query) ? $query : '');
    }

    /**
     * Fill the query box with an example code and trace it immediately.
     */
    public function traceExample(string $code): void
    {
        $code = trim($code);

        $this->data['query'] = $code;
        $this->runTrace($code);
    }

    /**
     * Demo records offered as one-click examples in the empty state. A chip
     * is only returned when the matching record really exists in the database.
     *
     * @return array<int, array{code: string, kind: string, icon: string}>
     */
    public function demoExamples(): array
    {
        $candidates = [
            ['code' => 'LOT-DEMO-01', 'kind' => 'Animal lot', 'icon' => 'heroicon-m-identification', 'exists' => Lot::query()->where('code', 'LOT-DEMO-01')->exists()],
            ['code' => 'CUT-DEMO-01', 'kind' => 'Cut batch', 'icon' => 'heroicon-m-scissors', 'exists' => CutBatch::query()->where('code', 'CUT-DEMO-01')->exists()],
            ['code' => 'MFG-DEMO-01', 'kind' => 'Mfg batch', 'icon' => 'heroicon-m-fire', 'exists' => ManufacturingBatch::query()->where('code', 'MFG-DEMO-01')->exists()],
            ['code' => 'ORD-DEMO-01', 'kind' => 'Order', 'icon' => 'heroicon-m-shopping-bag', 'exists' => Order::query()->where('order_number', 'ORD-DEMO-01')->exists()],
            ['code' => 'PORK-MINCE', 'kind' => 'SKU', 'icon' => 'heroicon-m-tag', 'exists' => Product::query()->where('sku', 'PORK-MINCE')->exists()],
        ];

        $examples = [];

        foreach ($candidates as $candidate) {
            if (! $candidate['exists']) {
                continue;
            }

            unset($candidate['exists']);
            $examples[] = $candidate;
        }

        return $examples;
    }

    /**
     * Trace a code and rebuild the stepper data that goes with the result.
     */
    protected function runTrace(string $query): void
    {
        $query = trim($query);

        $trace = app(TraceService::class)->resolve($query);

        $this->trace = $trace;
        $this->error = $trace ? null : "No record found for \"{$query}\".";

        if ($trace) {
            $lineage = $this->lineageFor($trace);

            $this->stages = $lineage['stages'];
            $this->quickPrints = $lineage['prints'];
        } else {
            $this->stages = [];
            $this->quickPrints = [];
        }
    }

    /**
     * Compose the lineage stepper and the quick-print shortcuts from the
     * structured result returned by TraceService. Values are read defensively
     * so an unusual or partial trace never breaks the page.
     *
     * @param  array<string, mixed>  $trace
     * @return array{stages: array<int, array<string, mixed>>, prints: array<int, array<string, string>>}
     */
    protected function lineageFor(array $trace): array
    {
        $upstream = collect($trace['upstream'] ?? [])->filter(fn ($row) => is_array($row))->values();
        $processing = is_array($trace['processing'] ?? null) ? $trace['processing'] : [];
        $downstream = is_array($trace['downstream'] ?? null) ? $trace['downstream'] : [];

        $cutBatches = collect($processing['cut_batches'] ?? [])->filter()->values();
        $manufacturingBatches = collect($processing['manufacturing_batches'] ?? [])->filter()->values();
        $distributions = collect($downstream['distributions'] ?? [])->filter()->values();
        $orders = collect($downstream['orders'] ?? [])->filter()->values();

        // Animal lots: the traced lot itself, the "Animal Lot" rows already in
        // the upstream list, and any lot linked directly from an order line.
        $lotCodes = collect();

        if (($trace['model'] ?? null) instanceof Lot && filled($trace['code'] ?? null)) {
            $lotCodes->push(trim((string) $trace['code']));
        }

        foreach ($upstream as $row) {
            if (($row['label'] ?? null) === 'Animal Lot' && filled($row['code'] ?? null)) {
                $lotCodes->push(trim((string) $row['code']));
            }
        }

        foreach (collect($trace['items'] ?? []) as $item) {
            if ($item === null) {
                continue;
            }

            foreach ([data_get($item, 'lot.code'), data_get($item, 'cutBatch.lot.code')] as $code) {
                if (filled($code)) {
                    $lotCodes->push(trim((string) $code));
                }
            }
        }

        $lotCodes = $lotCodes->filter()->unique()->values();
        $cutCodes = $cutBatches->map(fn ($cut) => trim((string) ($cut->code ?? '')))->filter()->unique()->values();
        $manufacturingCodes = $manufacturingBatches->map(fn ($batch) => trim((string) ($batch->code ?? '')))->filter()->unique()->values();
        $distributionCodes = $distributions->map(fn ($distribution) => trim((string) ($distribution->code ?? '')))->filter()->unique()->values();
        $orderCodes = $orders->map(fn ($order) => trim((string) ($order->order_number ?? '')))->filter()->unique()->values();

        $cutWeight = (float) $cutBatches->sum(fn ($cut) => (float) ($cut->quantity_kg ?? 0));
        $manufacturingQuantity = (float) $manufacturingBatches->sum(fn ($batch) => (float) ($batch->quantity ?? 0));
        $manufacturingUnits = $manufacturingBatches->map(fn ($batch) => trim((string) ($batch->unit ?? '')))->filter()->unique()->values();
        $orderValue = (float) $orders->sum(fn ($order) => (float) ($order->total ?? 0));

        $number = static fn (float $value): string => rtrim(rtrim(number_format($value, 3, '.', ''), '0'), '.') ?: '0';

        $lotCount = $lotCodes->count();
        $cutCount = $cutCodes->count();
        $manufacturingCount = $manufacturingCodes->count();
        $distributionCount = $distributionCodes->count();
        $orderCount = $orderCodes->count();

        $lotHint = $lotCount.' '.($lotCount === 1 ? 'lot' : 'lots').' · own plant';
        $cutHint = $cutCount.' '.($cutCount === 1 ? 'batch' : 'batches').($cutWeight > 0 ? ' · '.$number($cutWeight).' kg' : '');
        $manufacturingHint = $manufacturingCount.' '.($manufacturingCount === 1 ? 'batch' : 'batches');

        if ($manufacturingQuantity > 0) {
            $manufacturingHint .= ' · '.$number($manufacturingQuantity).($manufacturingUnits->count() === 1 ? ' '.$manufacturingUnits->first() : '');
        }

        $distributionHint = $distributionCount.' '.($distributionCount === 1 ? 'dispatch' : 'dispatches');
        $orderHint = $orderCount.' '.($orderCount === 1 ? 'order' : 'orders').($orderValue > 0 ? ' · ₹'.number_format($orderValue, 2) : '');

        $makeStage = static function (string $key, string $label, string $icon, string $anchor, $codes) use ($lotHint, $cutHint, $manufacturingHint, $distributionHint, $orderHint): array {
            $count = $codes->count();
            $hint = match ($key) {
                'lot' => $lotHint,
                'cut' => $cutHint,
                'mfg' => $manufacturingHint,
                'distribution' => $distributionHint,
                'order' => $orderHint,
                default => '',
            };

            return [
                'key' => $key,
                'label' => $label,
                'icon' => $icon,
                'anchor' => $anchor,
                'active' => $count > 0,
                'value' => $count > 0
                    ? $codes->first().($count > 1 ? ' +'.($count - 1) : '')
                    : '—',
                'hint' => $count > 0 ? $hint : 'No records',
            ];
        };

        $stages = [
            $makeStage('lot', 'Animal Lot', 'heroicon-m-identification', 'trace-upstream', $lotCodes),
            $makeStage('cut', 'Cut Batch', 'heroicon-m-scissors', 'trace-cut-batches', $cutCodes),
            $makeStage('mfg', 'Mfg Batch', 'heroicon-m-fire', 'trace-mfg-batches', $manufacturingCodes),
            $makeStage('distribution', 'Distribution', 'heroicon-m-truck', 'trace-distributions', $distributionCodes),
            $makeStage('order', 'Order / Sale', 'heroicon-m-shopping-bag', 'trace-orders', $orderCodes),
        ];

        // Quick print shortcuts mirror the label actions on the record tables:
        // a user only gets the print button for a record type they can open
        // in its resource (admin / plant-manager for lots, cuts and batches).
        $prints = [];

        if (LotResource::canViewAny()) {
            foreach ($lotCodes as $code) {
                $prints[] = ['code' => $code, 'type' => 'lot', 'short' => 'Lot', 'label' => 'animal lot'];
            }
        }

        if (CutBatchResource::canViewAny()) {
            foreach ($cutCodes as $code) {
                $prints[] = ['code' => $code, 'type' => 'cut', 'short' => 'Cut', 'label' => 'cut batch'];
            }
        }

        if (ManufacturingBatchResource::canViewAny()) {
            foreach ($manufacturingCodes as $code) {
                $prints[] = ['code' => $code, 'type' => 'mfg', 'short' => 'Mfg', 'label' => 'manufacturing batch'];
            }
        }

        return ['stages' => $stages, 'prints' => $prints];
    }
}
