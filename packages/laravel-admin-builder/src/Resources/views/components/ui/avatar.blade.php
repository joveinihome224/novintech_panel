@props([
    'src' => null,
    'name' => null,
    'size' => 'md',
    'color' => 'secondary',
    'bordered' => false,
    'link' => null
])

@php
    $sizePx = match($size) {
        'xs' => 24,
        'sm' => 32,
        'md' => 40,
        'lg' => 48,
        'xl' => 64,
        '2xl' => 96,
        default => 40,
    };

    $sizeClass = "avatar-" . $size;
    $colorMap = [
        'primary' => 'bg-primary',
        'secondary' => 'bg-secondary',
        'success' => 'bg-success',
        'danger' => 'bg-danger',
        'warning' => 'bg-warning',
        'info' => 'bg-info',
        'light' => 'bg-light',
        'dark' => 'bg-dark',
    ];
    $bgColor = $colorMap[$color] ?? 'bg-secondary';

    // Get initials
    $initials = '?';
    if ($name) {
        $words = explode(' ', trim($name));
        $initials = '';
        foreach ($words as $word) {
            if (!empty($word)) {
                $initials .= mb_substr($word, 0, 1, 'UTF-8');
            }
            if (mb_strlen($initials) >= 2) break;
        }
        $initials = strtoupper($initials);
    }

    $fontSize = match($size) {
        'xs' => 'fs-7',
        'sm' => 'fs-6',
        'md' => 'fs-5',
        'lg' => 'fs-4',
        'xl' => 'fs-3',
        '2xl' => 'fs-1',
        default => 'fs-5',
    };

    $borderClass = $bordered ? 'border border-2 border-white' : '';
@endphp

@if($link)
    <a href="{{ $link }}" class="text-decoration-none">
@endif

<div class="d-inline-flex align-items-center justify-content-center overflow-hidden rounded-circle {{ $bgColor }} {{ $borderClass }}"
     style="width: {{ $sizePx }}px; height: {{ $sizePx }}px;">
    @if($src)
        <img src="{{ $src }}" alt="{{ $name ?? 'avatar' }}" class="w-100 h-100 object-fit-cover">
    @else
        <span class="text-white {{ $fontSize }} fw-medium">{{ $initials }}</span>
    @endif
</div>

@if($link)
    </a>
@endif
