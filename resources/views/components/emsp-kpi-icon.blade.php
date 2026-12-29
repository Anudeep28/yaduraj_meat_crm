@props(['icon', 'tone' => 'info'])

<span {{ $attributes->class(['emsp-kpi-icon', 'emsp-kpi-icon-'.$tone]) }} aria-hidden="true">
    <x-filament::icon :icon="$icon" class="emsp-kpi-icon-glyph" />
</span>
