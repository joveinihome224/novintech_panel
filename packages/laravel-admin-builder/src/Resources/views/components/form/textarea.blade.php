@props([
    'name',
    'value' => null,
    'label' => null,
    'placeholder' => null,
    'rows' => 4,
    'required' => false,
    'disabled' => false,
    'helper' => null,
    'error' => null,
    'class' => ''
])

@php
    $hasError = !empty($error);
    $textareaClass = 'form-control';
    if ($hasError) {
        $textareaClass .= ' is-invalid';
    }
    if ($class) {
        $textareaClass .= ' ' . $class;
    }
@endphp

<div class="mb-3">
    @if($label)
        <label for="{{ $name }}" class="form-label">
            {{ $label }}
            @if($required) <span class="text-danger">*</span> @endif
        </label>
    @endif

    <textarea name="{{ $name }}"
              id="{{ $name }}"
              rows="{{ $rows }}"
              placeholder="{{ $placeholder }}"
              class="{{ $textareaClass }}"
              {{ $required ? 'required' : '' }}
              {{ $disabled ? 'disabled' : '' }}
              {{ $attributes->except(['class']) }}>{{ old($name, $value) }}</textarea>

    @if($helper && !$hasError)
        <div class="form-text">{{ $helper }}</div>
    @endif

    @if($hasError)
        <div class="invalid-feedback d-block">{{ $error }}</div>
    @endif
</div>
