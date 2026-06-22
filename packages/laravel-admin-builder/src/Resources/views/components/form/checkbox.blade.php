@props([
    'name',
    'checked' => false,
    'label' => null,
    'value' => '1',
    'disabled' => false
])

<div class="form-check mb-2">
    <input type="checkbox"
           name="{{ $name }}"
           id="{{ $name }}"
           value="{{ $value }}"
           class="form-check-input"
           {{ $checked ? 'checked' : '' }}
           {{ $disabled ? 'disabled' : '' }}
           {{ $attributes->except(['class']) }}>

    @if($label)
        <label class="form-check-label" for="{{ $name }}">
            {{ $label }}
        </label>
    @endif
</div>
