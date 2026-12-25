<div style="border:1px solid #e6c98f;background:#fff7e6;border-radius:.6rem;padding:.65rem .85rem;font-size:.8rem;color:#5a4317;line-height:1.55">
    <div style="font-weight:700;color:#7a5410;">Expiring stock — consider a discount</div>
    <div style="margin-top:.2rem">
        {{ $prompt['batch'] }} · {{ number_format($prompt['remaining'], 3) }} kg · expires {{ $prompt['expiry_label'] }}
        ({{ $prompt['days'] < 0 ? 'expired' : $prompt['days'].' day(s) left' }}).
    </div>
    <div style="margin-top:.25rem">
        Suggested: <strong>{{ $prompt['discount_pct'] }}% off</strong> → <strong>₹{{ number_format($prompt['suggested_rate'], 2) }}/kg</strong>
        (list ₹{{ number_format($prompt['list_rate'], 2) }}). Use <em>Apply expiry discount</em> to set this rate — sell oldest stock first.
    </div>
</div>
