@props(['color' => 'gray'])

@php
    $tone = match ($color) {
        'success' => 'emsp-badge-success',
        'info' => 'emsp-badge-info',
        'warning' => 'emsp-badge-warning',
        'danger' => 'emsp-badge-danger',
        'primary' => 'emsp-badge-primary',
        default => 'emsp-badge-neutral',
    };
@endphp

<span {{ $attributes->class(['emsp-badge', $tone]) }}>{{ $slot }}</span>
