@php
    $waiting = (bool) ($usage['waiting'] ?? false);
    $chips = $usage['chips'] ?? [];
    $animals = (int) ($usage['animals'] ?? 0);
    $message = $usage['message'] ?? null;
@endphp

<div class="space-y-2" role="group" aria-label="Remaining pieces per cut type">
    <div class="flex flex-wrap items-center gap-1.5">
        <span class="text-sm font-semibold">Remaining pieces</span>

        @if ($waiting)
            <span class="emsp-badge emsp-badge-neutral opacity-50" aria-disabled="true">Waiting</span>
            <span class="text-xs emsp-muted">choose a lot and Animals cut</span>
        @else
            <span class="emsp-badge emsp-badge-brand">Animals cut: {{ $animals }}</span>
            <span class="text-xs emsp-muted">used / allowed · left</span>
        @endif
    </div>

    @if ($waiting && filled($message))
        <p class="text-xs emsp-muted">{{ $message }}</p>
    @endif

    <div class="flex flex-wrap items-center gap-1.5">
        @foreach ($chips as $chip)
            @php
                $state = $chip['state'] ?? 'available';
                $badge = match ($state) {
                    'over' => 'emsp-badge-danger',
                    'full', 'waiting' => 'emsp-badge-neutral opacity-50',
                    default => (($chip['used'] ?? 0) > 0) ? 'emsp-badge-brand' : 'emsp-badge-neutral',
                };
                $detail = match ($state) {
                    'waiting' => '—',
                    'over' => $chip['used'].'/'.$chip['allowed'].' · over '.$chip['over'],
                    default => $chip['used'].'/'.$chip['allowed'].' · '.$chip['remaining'].' left',
                };
            @endphp

            <span
                class="emsp-badge {{ $badge }} flex-wrap !whitespace-normal"
                @if ($state === 'waiting') aria-disabled="true" @endif
                title="{{ $chip['label'] }} — {{ $state === 'waiting' ? 'waiting for an Animal Lot and Animals cut' : $detail }}"
            >
                <span>{{ $chip['label'] }}</span>
                <span class="font-normal">· {{ $detail }}</span>
            </span>
        @endforeach
    </div>
</div>
