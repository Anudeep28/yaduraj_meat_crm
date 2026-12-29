@php
    $quantityIsNumeric = is_numeric($quantity ?? null);
    $rateIsNumeric = is_numeric($rate ?? null);

    $quantityValue = $quantityIsNumeric ? (float) $quantity : 0.0;
    $rateValue = $rateIsNumeric ? (float) $rate : 0.0;

    // Mirrors DailySale::saving(): amount = round(quantity_kg * rate_per_kg, 2).
    $total = round($quantityValue * $rateValue, 2);

    // Group whole rupees the Indian way (last three digits, then pairs): 12,34,567.00.
    $formatIndian = static function (float $amount, int $decimals = 2): string {
        $formatted = number_format(abs($amount), $decimals, '.', '');
        [$whole, $fraction] = array_pad(explode('.', $formatted), 2, '');

        if (strlen($whole) > 3) {
            $whole = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', substr($whole, 0, -3)).','.substr($whole, -3);
        }

        return $fraction !== '' ? $whole.'.'.$fraction : $whole;
    };

    $totalLabel = ($total < 0 ? '−' : '').'₹'.$formatIndian($total);

    $quantityLabel = rtrim(rtrim(number_format($quantityValue, 3, '.', ''), '0'), '.');
    $quantityLabel = $quantityLabel === '' ? '0' : $quantityLabel;
    $rateLabel = ($rateValue < 0 ? '−' : '').'₹'.$formatIndian($rateValue).'/kg';

    $hasQuantity = $quantityIsNumeric && ($quantityValue != 0.0);
    $hasRate = $rateIsNumeric && ($rateValue != 0.0);
    $hasBreakdown = $hasQuantity && $hasRate;

    if (! $hasQuantity && ! $hasRate) {
        $summary = 'Enter quantity and rate';
    } elseif (! $hasQuantity) {
        $summary = 'Enter quantity to see the total';
    } elseif (! $hasRate) {
        $summary = 'Enter rate to see the total';
    } else {
        $summary = $quantityLabel.' kg × '.$rateLabel;
    }
@endphp

<div style="display:flex;justify-content:flex-end;width:100%">
    <div
        role="status"
        aria-live="polite"
        class="emsp-badge emsp-badge-warning"
        style="flex-wrap:wrap;justify-content:flex-end;gap:.15rem .75rem;max-width:100%;box-sizing:border-box;padding:.55rem 1.05rem;border:1px solid #e6c98f;border-radius:1.25rem;background:linear-gradient(135deg,#fffaf0 0%,#fff2dc 100%);box-shadow:inset 0 1px 0 rgba(255,255,255,.9),0 14px 28px -22px rgba(61,13,22,.55);white-space:normal;line-height:1.3;text-align:right"
    >
        <span style="font-size:.66rem;font-weight:700;letter-spacing:.09em;text-transform:uppercase;color:#8a6a34;white-space:nowrap">Sale total</span>
        <span style="font-size:1.35rem;font-weight:700;line-height:1.15;color:#6d1726;font-variant-numeric:tabular-nums lining-nums;white-space:nowrap">{{ $totalLabel }}</span>
        @if ($hasBreakdown)
            <span style="font-size:.76rem;font-weight:500;color:#7a5410;white-space:nowrap">{{ $summary }}</span>
        @else
            <span style="font-size:.76rem;font-weight:500;color:#8a6a34">{{ $summary }}</span>
        @endif
    </div>
</div>
