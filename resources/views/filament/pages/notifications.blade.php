<x-filament-panels::page>
    @include('filament.partials.ui-styles')

    @if (count($notifications) === 0)
        <div class="emsp-card" style="text-align:center;padding:2rem">
            <div style="font-size:1.05rem;font-weight:700;color:#2a1a1b">You're all caught up</div>
            <div class="emsp-muted" style="margin-top:.35rem">Restock requests, low-stock digests and delivery alerts will appear here.</div>
        </div>
    @else
        <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap;margin-bottom:1rem">
            <div class="emsp-muted" style="font-size:.82rem">{{ count($notifications) }} notification(s) · updates every 30s <x-emsp-info tip="This page refreshes automatically every 30 seconds. Unread notifications are highlighted with a burgundy bar." /></div>
            <button type="button" wire:click="markAllRead" class="emsp-btn emsp-btn-light">Mark all as read<x-emsp-info tip="Mark every notification in this list as read. The unread count on the bell resets." /></button>
        </div>

        <div wire:poll.30s="load" style="display:flex;flex-direction:column;gap:.65rem">
            @foreach ($notifications as $note)
                @php
                    $dot = match ($note['color']) {
                        'warning' => '#c9963c',
                        'success' => '#2f7d5b',
                        'danger' => '#c0392b',
                        'info' => '#8a7a6a',
                        default => '#7a1e2b',
                    };
                @endphp
                <div class="emsp-card" style="display:flex;gap:.85rem;align-items:flex-start;{{ $note['read'] ? '' : 'border-left:4px solid #7a1e2b;background:#fffaf6;' }}">
                    <span class="emsp-dot" style="margin-top:.45rem;background:{{ $dot }};width:.7rem;height:.7rem"></span>
                    <div style="flex:1;min-width:0">
                        <div style="display:flex;justify-content:space-between;gap:1rem;flex-wrap:wrap">
                            <div style="font-weight:700;color:#2a1a1b;font-size:.92rem">{{ $note['title'] }}</div>
                            <div class="emsp-muted" style="font-size:.75rem;white-space:nowrap" title="{{ $note['created_full'] }}">{{ $note['created_at'] }}</div>
                        </div>
                        @if ($note['body'])
                            <div style="font-size:.82rem;color:#4a3f36;margin-top:.25rem;line-height:1.5">{{ $note['body'] }}</div>
                        @endif
                        <div style="display:flex;gap:.5rem;margin-top:.55rem;flex-wrap:wrap">
                            @if (! $note['read'])
                                <button type="button" wire:click="markRead('{{ $note['id'] }}')" class="emsp-btn" style="height:1.9rem;padding:0 .65rem;font-size:.75rem">Mark as read<x-emsp-info tip="Mark this notification as read. It stays in your list but is no longer highlighted or counted on the bell." /></button>
                            @endif
                            <button type="button" wire:click="deleteNotification('{{ $note['id'] }}')" class="emsp-btn emsp-btn-light" style="height:1.9rem;padding:0 .65rem;font-size:.75rem">Dismiss<x-emsp-info tip="Remove this notification from your list permanently. It cannot be restored." /></button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-filament-panels::page>
