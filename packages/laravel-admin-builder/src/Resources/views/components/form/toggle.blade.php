@props([
    'name',
    'checked' => false,
    'label' => null,
    'disabled' => false
])

@php
    $toggleId = $name . '_' . uniqid();
@endphp

<div class="form-check form-switch mb-2">
    <input type="checkbox"
           name="{{ $name }}"
           id="{{ $toggleId }}"
           class="form-check-input"
           role="switch"
           {{ $checked ? 'checked' : '' }}
           {{ $disabled ? 'disabled' : '' }}
           {{ $attributes->except(['class']) }}>

    @if($label)
        <label class="form-check-label" for="{{ $toggleId }}">
            {{ $label }}
        </label>
    @endif
</div>
