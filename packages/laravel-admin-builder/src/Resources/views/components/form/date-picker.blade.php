@props([
    'name',
    'value' => null,
    'label' => null,
    'placeholder' => null,
    'required' => false,
    'disabled' => false,
    'helper' => null,
    'error' => null,
    'format' => 'YYYY-MM-DD',
    'class' => ''
])

@php
    $hasError = !empty($error);
    $inputClass = 'form-control datepicker';
    if ($hasError) {
        $inputClass .= ' is-invalid';
    }
    if ($class) {
        $inputClass .= ' ' . $class;
    }
    $pickerId = $name . '_' . uniqid();
@endphp

<div class="mb-3">
    @if($label)
        <label for="{{ $pickerId }}" class="form-label">
            {{ $label }}
            @if($required) <span class="text-danger">*</span> @endif
        </label>
    @endif

    <input type="text"
           name="{{ $name }}"
           id="{{ $pickerId }}"
           value="{{ old($name, $value) }}"
           placeholder="{{ $placeholder }}"
           class="{{ $inputClass }}"
           data-format="{{ $format }}"
           autocomplete="off"
           {{ $required ? 'required' : '' }}
           {{ $disabled ? 'disabled' : '' }}
           {{ $attributes->except(['class']) }}>

    @if($helper && !$hasError)
        <div class="form-text">{{ $helper }}</div>
    @endif

    @if($hasError)
        <div class="invalid-feedback d-block">{{ $error }}</div>
    @endif
</div>

@once
@push('scripts')
<link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.datepicker').forEach(function(input) {
            flatpickr(input, {
                dateFormat: input.dataset.format || 'Y-m-d',
                allowInput: true,
                locale: {
                    firstDayOfWeek: 1
                }
            });
        });
    });
</script>
@endpush
@endonce
