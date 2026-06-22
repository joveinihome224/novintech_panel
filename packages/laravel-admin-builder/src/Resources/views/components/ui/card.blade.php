@props([
    'title' => null,
    'shadow' => 'sm',
    'padding' => 'md',
    'headerClass' => '',
    'bodyClass' => '',
    'footerClass' => ''
])

@php
    $shadowClass = match($shadow) {
        'none' => 'shadow-none',
        'sm' => 'shadow-sm',
        'md' => 'shadow',
        'lg' => 'shadow-lg',
        'xl' => 'shadow-xl',
        default => 'shadow-sm',
    };

    $paddingClass = match($padding) {
        'none' => 'p-0',
        'sm' => 'p-2',
        'md' => 'p-3 p-md-4',
        'lg' => 'p-4 p-md-5',
        default => 'p-3 p-md-4',
    };
@endphp

<div class="card {{ $shadowClass }}">
    @if($title)
        <div class="card-header {{ $headerClass }}">
            <h5 class="card-title mb-0">{{ $title }}</h5>
        </div>
    @endif

    <div class="card-body {{ $bodyClass }} {{ $paddingClass }}">
        {{ $slot }}
    </div>

    @if(isset($footer))
        <div class="card-footer {{ $footerClass }}">
            {{ $footer }}
        </div>
    @endif
</div>
