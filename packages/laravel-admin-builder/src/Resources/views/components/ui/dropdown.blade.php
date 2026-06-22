@props([
    'triggerText' => '',
    'triggerIcon' => null,
    'align' => 'right',
    'width' => 'w-48',
    'triggerType' => 'button'
])

<div class="dropdown">
    @if($triggerType === 'icon-button')
        <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button"
                data-bs-toggle="dropdown" aria-expanded="false">
            <i class="{{ $triggerIcon ?? 'bi-three-dots-vertical' }}"></i>
        </button>
    @else
        <button class="btn btn-outline-secondary dropdown-toggle" type="button"
                data-bs-toggle="dropdown" aria-expanded="false">
            @if($triggerIcon)
                <i class="{{ $triggerIcon }}"></i>
            @endif
            {{ $triggerText }}
        </button>
    @endif

    <ul class="dropdown-menu {{ $align === 'right' ? 'dropdown-menu-end' : '' }}" style="min-width: {{ $width }};">
        {{ $slot }}
    </ul>
</div>
