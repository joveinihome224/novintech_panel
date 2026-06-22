@props(['size' => 'md', 'color' => 'primary'])

@php
    $spinnerSize = match($size) {
        'xs' => 'spinner-border-sm',
        'sm' => 'spinner-border-sm',
        'md' => '',
        'lg' => 'spinner-border-lg',
        'xl' => 'spinner-border-lg',
        default => '',
    };

    $colorClass = match($color) {
        'primary' => 'text-primary',
        'secondary' => 'text-secondary',
        'success' => 'text-success',
        'danger' => 'text-danger',
        'warning' => 'text-warning',
        'info' => 'text-info',
        'white' => 'text-white',
        'dark' => 'text-dark',
        default => 'text-primary',
    };
@endphp

<div class="spinner-border {{ $spinnerSize }} {{ $colorClass }}" role="status">
    <span class="visually-hidden">Loading...</span>
</div>
