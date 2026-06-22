@props([
    'text' => '',
    'type' => 'primary',
    'size' => 'md',
    'variant' => 'solid',
    'disabled' => false,
    'loading' => false,
    'icon' => null,
    'iconPosition' => 'left',
    'fullWidth' => false,
    'rounded' => false,
    'href' => null,
    'target' => '_self',
    'buttonType' => 'button'
])

@php
    // Map variants to Bootstrap classes
    $variantMap = [
        'solid' => 'btn',
        'outline' => 'btn-outline',
        'ghost' => 'btn-link',
    ];

    $btnClass = $variantMap[$variant] ?? 'btn';
    $btnSize = match($size) {
        'xs' => 'btn-sm',
        'sm' => 'btn-sm',
        'md' => '',
        'lg' => 'btn-lg',
        default => '',
    };

    $btnColor = match($type) {
        'primary' => 'primary',
        'secondary' => 'secondary',
        'success' => 'success',
        'danger' => 'danger',
        'warning' => 'warning',
        'info' => 'info',
        default => 'primary',
    };

    $classes = $btnClass . '-' . $btnColor;
    if ($btnSize) {
        $classes .= ' ' . $btnSize;
    }
    if ($fullWidth) {
        $classes .= ' w-100';
    }
    if ($rounded) {
        $classes .= ' rounded-pill';
    }
    if ($disabled || $loading) {
        $classes .= ' disabled';
    }
@endphp

@if($href)
    <a href="{{ $href }}"
       target="{{ $target }}"
       class="btn {{ $classes }}"
       {{ $disabled ? 'aria-disabled="true" tabindex="-1"' : '' }}>
        @if($loading)
            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
        @elseif($icon && $iconPosition === 'left')
            <i class="{{ $icon }}"></i>
        @endif

        {{ $text }}

        @if($icon && $iconPosition === 'right' && !$loading)
            <i class="{{ $icon }}"></i>
        @endif
    </a>
@else
    <button type="{{ $buttonType }}"
            class="btn {{ $classes }}"
            {{ $disabled ? 'disabled' : '' }}>
        @if($loading)
            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
        @elseif($icon && $iconPosition === 'left')
            <i class="{{ $icon }}"></i>
        @endif

        {{ $text }}

        @if($icon && $iconPosition === 'right' && !$loading)
            <i class="{{ $icon }}"></i>
        @endif
    </button>
@endif
