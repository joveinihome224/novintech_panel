@props([
    'id',
    'title' => '',
    'size' => 'md',
    'closeOnBackdrop' => true,
    'showCloseButton' => true,
    'confirmText' => null,
    'cancelText' => null,
    'showConfirm' => false,
    'showCancel' => true,
    'confirmColor' => 'primary'
])

@php
    $modalSize = match($size) {
        'sm' => 'modal-sm',
        'md' => '',
        'lg' => 'modal-lg',
        'xl' => 'modal-xl',
        'full' => 'modal-fullscreen',
        default => '',
    };
@endphp

<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}Label" aria-hidden="true">
    <div class="modal-dialog {{ $modalSize }}">
        <div class="modal-content">
            {{-- Header --}}
            <div class="modal-header">
                <h5 class="modal-title" id="{{ $id }}Label">{{ $title }}</h5>
                @if($showCloseButton)
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                @endif
            </div>

            {{-- Body --}}
            <div class="modal-body">
                {{ $slot }}
            </div>

            {{-- Footer --}}
            @if($showConfirm || $showCancel)
                <div class="modal-footer">
                    @if($showCancel)
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            {{ $cancelText ?? 'Cancel' }}
                        </button>
                    @endif

                    @if($showConfirm)
                        <button type="button" class="btn btn-{{ $confirmColor }}"
                                data-bs-dismiss="modal"
                                onclick="window.dispatchEvent(new CustomEvent('modal-confirm', { detail: { id: '{{ $id }}' } }))">
                            {{ $confirmText ?? 'Confirm' }}
                        </button>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
