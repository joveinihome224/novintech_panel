@props([
    'type' => 'info',
    'message' => null,
    'dismissible' => false,
    'icon' => null
])

@php
    $alertClass = match($type) {
        'success' => 'alert-success',
        'error' => 'alert-danger',
        'warning' => 'alert-warning',
        'info' => 'alert-info',
        default => 'alert-info',
    };
    $iconClass = $icon ?? match($type) {
        'success' => 'bi-check-circle-fill',
        'error' => 'bi-exclamation-circle-fill',
        'warning' => 'bi-exclamation-triangle-fill',
        default => 'bi-info-circle-fill',
    };
@endphp

<div class="alert {{ $alertClass }} {{ $dismissible ? 'alert-dismissible' : '' }} fade show" role="alert">
    <div class="d-flex align-items-center gap-2">
        <i class="bi {{ $iconClass }}"></i>

        <div class="flex-grow-1">
            @if($message)
                {{ $message }}
            @else
                {{ $slot }}
            @endif
        </div>

        @if($dismissible)
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        @endif
    </div>
</div>
