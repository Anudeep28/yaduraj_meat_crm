<?php

namespace App\Filament\Pages;

use App\Filament\Resources\CutBatchResource;
use App\Filament\Resources\LotResource;
use App\Filament\Resources\ManufacturingBatchResource;
use App\Models\CutBatch;
use App\Models\Lot;
use App\Models\ManufacturingBatch;
use App\Support\Qr;
use Carbon\Carbon;
use Filament\Pages\Page;

/**
 * Print-ready QR label for a lot, cut batch or manufacturing batch.
 *
 * Opened from the record tables as ?code=...&type=lot|cut|mfg. The label can
 * be previewed and printed either as a single 50 × 30 mm thermal-roll sticker
 * or as an A4 sheet of 10 identical labels (2 × 5) with cut guides. The format
 * lives in the page URL (?format=a4) and is synced client-side, so switching
 * formats never reloads or loses the record.
 */
class LabelPage extends Page
{
    protected static string $view = 'filament.pages.label';

    protected static bool $shouldRegisterNavigation = false;

    public ?string $code = null;

    public ?string $type = null;

    /** Short badge text shown on the sticker, e.g. "Animal lot". */
    public ?string $kind = null;

    public ?string $qr = null;

    public ?string $label = null;

    public ?string $expiry = null;

    public ?string $itemName = null;

    public bool $recordFound = false;

    public bool $expired = false;

    /**
     * Compact metadata lines printed under the item name.
     *
     * @var array<int, string>
     */
    public array $metaLines = [];

    /** "thermal" (50 × 30 mm single sticker) or "a4" (10-up sheet). */
    public string $printFormat = 'thermal';

    /** Number of identical labels laid out on an A4 sheet (2 columns × 5 rows). */
    public int $copies = 10;

    public ?string $indexUrl = null;

    public ?string $indexLabel = null;

    public function getTitle(): string
    {
        return 'QR Label';
    }

    public function getSubheading(): ?string
    {
        return 'Preview and print this record as a 50 × 30 mm thermal sticker or an A4 sheet of labels.';
    }

    public function mount(): void
    {
        $requestedType = request()->query('type', 'lot');

        $this->type = in_array($requestedType, ['lot', 'cut', 'mfg'], true) ? $requestedType : 'lot';

        $requestedCode = request()->query('code');

        $this->code = is_string($requestedCode) && trim($requestedCode) !== '' ? trim($requestedCode) : null;

        // Deep-linkable print format, e.g. /admin/label-page?code=LOT-1&type=lot&format=a4
        $this->printFormat = request()->query('format') === 'a4' ? 'a4' : 'thermal';

        [$this->label, $this->kind, $this->indexLabel] = match ($this->type) {
            'cut' => ['Cut Batch', 'Cut batch', 'Cut Batches'],
            'mfg' => ['Manufacturing Batch', 'Mfg batch', 'Manufacturing Batches'],
            default => ['Animal Lot', 'Animal lot', 'Animal Lots'],
        };

        $this->indexUrl = match ($this->type) {
            'cut' => CutBatchResource::getUrl('index'),
            'mfg' => ManufacturingBatchResource::getUrl('index'),
            default => LotResource::getUrl('index'),
        };

        if ($this->code === null) {
            return;
        }

        $record = match ($this->type) {
            'cut' => CutBatch::query()->where('code', $this->code)->with('lot')->first(),
            'mfg' => ManufacturingBatch::query()->where('code', $this->code)->with('product')->first(),
            default => Lot::query()->where('code', $this->code)->first(),
        };

        if ($record === null) {
            return;
        }

        $this->recordFound = true;
        $this->qr = Qr::dataUri($this->code, 260);

        $this->expiry = $this->type === 'lot' ? null : $record->expiry_date?->toDateString();
        $this->expired = $this->expiry !== null && Carbon::parse($this->expiry)->endOfDay()->isPast();

        if ($this->type === 'cut') {
            /** @var CutBatch $record */
            $this->fillCutBatch($record);
        } elseif ($this->type === 'mfg') {
            /** @var ManufacturingBatch $record */
            $this->fillManufacturingBatch($record);
        } else {
            /** @var Lot $record */
            $this->fillLot($record);
        }
    }

    /**
     * Species + animal count + optional live weight.
     */
    private function fillLot(Lot $lot): void
    {
        $this->itemName = $lot->speciesLabel();

        $parts = [];
        $count = (int) $lot->animal_count;

        if ($count > 0) {
            $parts[] = number_format($count).' '.($count === 1 ? 'animal' : 'animals');
        }

        $liveWeight = (float) $lot->live_weight_kg;

        if ($liveWeight > 0) {
            $parts[] = $this->formatQuantity($liveWeight).' kg live';
        }

        if ($parts !== []) {
            $this->metaLines[] = implode(' · ', $parts);
        }
    }

    /**
     * Cut type + produced quantity + source lot + butchering summary.
     */
    private function fillCutBatch(CutBatch $batch): void
    {
        $this->itemName = $batch->cutTypeLabel();

        $parts = [];
        $quantity = (float) $batch->quantity_kg;

        if ($quantity > 0) {
            $parts[] = $this->formatQuantity($quantity).' kg';
        }

        $animals = (int) $batch->animals_cut;

        if ($animals > 0) {
            $parts[] = number_format($animals).' '.($animals === 1 ? 'animal' : 'animals').' cut';
        }

        if ($parts !== []) {
            $this->metaLines[] = implode(' · ', $parts);
        }

        if ($batch->lot) {
            $this->metaLines[] = 'Lot '.$batch->lot->code;
        }

        // Parts + pieces (weights are already summed into the quantity above).
        // For a single-row batch this repeats the cut type with its piece count,
        // which is still useful; skip it only when it would be an exact duplicate.
        $summary = trim($batch->cutSummary(false));

        if ($summary !== '' && $summary !== '—' && $summary !== $batch->cutTypeLabel()) {
            $this->metaLines[] = $summary;
        }
    }

    /**
     * Product + quantity + unit.
     */
    private function fillManufacturingBatch(ManufacturingBatch $batch): void
    {
        $product = $batch->product;

        $this->itemName = $product?->name ?? 'Manufactured batch';

        $quantity = (float) $batch->quantity;
        $unit = trim((string) ($batch->unit ?? ''));

        if ($unit === '') {
            $unit = trim((string) ($product?->unit ?? ''));
        }

        if ($quantity > 0) {
            $this->metaLines[] = 'Qty '.$this->formatQuantity($quantity).($unit !== '' ? ' '.$unit : '');
        }
    }

    /**
     * Trim trailing zeros so 12.000 → "12", 12.500 → "12.5", 12.125 → "12.125".
     */
    private function formatQuantity(float $value): string
    {
        $formatted = rtrim(rtrim(number_format($value, 3, '.', ','), '0'), '.');

        return $formatted === '' ? '0' : $formatted;
    }
}
