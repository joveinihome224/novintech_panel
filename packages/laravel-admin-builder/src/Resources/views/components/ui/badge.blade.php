@props([
    'text' => '',
    'type' => 'primary',
    'size' => 'md',
    'variant' => 'filled',
    'dismissible' => false,
    'icon' => null
])

@php
    // Map variants to Bootstrap classes
    $badgeClass = match($variant) {
        'filled' => 'bg-' . $type . ' text-white',
        'outline' => 'border border-' . $type . ' text-' . $type . ' bg-transparent',
        'light' => 'bg-' . $type . '-subtle text-' . $type . '-emphasis',
        default => 'bg-' . $type . ' text-white',
    };

    $badgeSize = match($size) {
        'sm' => 'fs-6',
        'md' => 'fs-5',
        'lg' => 'fs-4',
        default => 'fs-6',
    };
@endphp

<span class="badge {{ $badgeClass }} {{ $badgeSize }} d-inline-flex align-items-center gap-1">
    @if($icon)
        <i class="{{ $icon }}"></i>
    @endif

    {{ $text }}

    @if($dismissible)
        <button type="button" class="btn-close btn-close-white btn-sm ms-1"
                aria-label="Close" onclick="this.parentElement.remove()"></button>
    @endif
</span>
