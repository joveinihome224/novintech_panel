@props([
    'name',
    'type' => 'text',
    'value' => null,
    'label' => null,
    'placeholder' => null,
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'icon' => null,
    'helper' => null,
    'error' => null,
    'class' => ''
])

@php
    $hasError = !empty($error);
    $inputClass = 'form-control';
    if ($hasError) {
        $inputClass .= ' is-invalid';
    }
    if ($class) {
        $inputClass .= ' ' . $class;
    }
    if ($icon) {
        $inputClass .= ' ps-5';
    }
@endphp

<div class="mb-3">
    @if($label)
        <label for="{{ $name }}" class="form-label">
            {{ $label }}
            @if($required) <span class="text-danger">*</span> @endif
        </label>
    @endif

    <div class="position-relative">
        @if($icon)
            <span class="position-absolute start-0 top-50 translate-middle-y ms-3 text-muted">
                <i class="{{ $icon }}"></i>
            </span>
        @endif

        <input type="{{ $type }}"
               name="{{ $name }}"
               id="{{ $name }}"
               value="{{ old($name, $value) }}"
               placeholder="{{ $placeholder }}"
               class="{{ $inputClass }}"
               {{ $required ? 'required' : '' }}
               {{ $disabled ? 'disabled' : '' }}
               {{ $readonly ? 'readonly' : '' }}
               {{ $attributes->except(['class']) }}>
    </div>

    @if($helper && !$hasError)
        <div class="form-text">{{ $helper }}</div>
    @endif

    @if($hasError)
        <div class="invalid-feedback d-block">{{ $error }}</div>
    @endif
</div>
