@php
    $storeId = \App\Support\StoreScope::lockedStoreId();
    $shop = $storeId ? \App\Models\Store::find($storeId) : null;
@endphp

<x-filament-widgets::widget>
    @include('filament.partials.ui-styles')

    <div class="emsp-hero">
        <div>
            <div class="emsp-hero-eyebrow">Managing</div>
            <div class="emsp-hero-title">{{ $shop?->name ?? 'My shop' }}</div>
            <div class="emsp-hero-sub">Signed in as {{ auth()->user()?->name }}</div>
        </div>

        <div class="emsp-hero-actions">
            <a class="emsp-btn" href="{{ \App\Filament\Resources\DailySaleResource::getUrl('create') }}">+ Record a sale</a>
            <a class="emsp-btn emsp-btn-light" href="{{ \App\Filament\Pages\StockPage::getUrl() }}">Stock levels</a>
            <a class="emsp-btn emsp-btn-light" href="{{ \App\Filament\Pages\ShopPerformancePage::getUrl() }}">Performance</a>
            <a class="emsp-btn emsp-btn-light" href="{{ \App\Filament\Resources\OrderResource::getUrl() }}">Orders</a>
        </div>
    </div>
</x-filament-widgets::widget>
