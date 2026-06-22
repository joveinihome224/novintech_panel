@props([
    'name',
    'value',
    'checked' => false,
    'label' => null,
    'disabled' => false
])

<div class="form-check mb-2">
    <input type="radio"
           name="{{ $name }}"
           id="{{ $name }}_{{ $value }}"
           value="{{ $value }}"
           class="form-check-input"
           {{ $checked ? 'checked' : '' }}
           {{ $disabled ? 'disabled' : '' }}
           {{ $attributes->except(['class']) }}>

    @if($label)
        <label class="form-check-label" for="{{ $name }}_{{ $value }}">
            {{ $label }}
        </label>
    @endif
</div>
