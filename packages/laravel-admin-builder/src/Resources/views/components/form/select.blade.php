@props([
    'name',
    'options' => [],
    'value' => null,
    'label' => null,
    'placeholder' => null,
    'required' => false,
    'disabled' => false,
    'multiple' => false,
    'helper' => null,
    'error' => null,
    'searchable' => false
])

@php
    $hasError = !empty($error);
    $selectClass = 'form-select';
    if ($hasError) {
        $selectClass .= ' is-invalid';
    }
    if ($searchable) {
        $selectClass .= ' select2-searchable';
    }
    $nameSuffix = $multiple ? '[]' : '';
    $multipleAttr = $multiple ? 'multiple' : '';
    $selectId = $name . '_' . uniqid();
@endphp

<div class="mb-3">
    @if($label)
        <label for="{{ $selectId }}" class="form-label">
            {{ $label }}
            @if($required) <span class="text-danger">*</span> @endif
        </label>
    @endif

    <select name="{{ $name }}{{ $nameSuffix }}"
            id="{{ $selectId }}"
            class="{{ $selectClass }}"
            {{ $multipleAttr }}
            {{ $required ? 'required' : '' }}
            {{ $disabled ? 'disabled' : '' }}
            data-placeholder="{{ $placeholder ?? 'Select...' }}"
            data-searchable="{{ $searchable ? 'true' : 'false' }}">

        @if($placeholder && !$multiple)
            <option value="">{{ $placeholder }}</option>
        @endif

        @foreach($options as $optionValue => $optionLabel)
            @php
                $selected = false;
                if ($multiple && is_array($value)) {
                    $selected = in_array($optionValue, $value);
                } else {
                    $selected = (string) $optionValue === (string) $value;
                }
            @endphp
            <option value="{{ $optionValue }}" {{ $selected ? 'selected' : '' }}>
                {{ $optionLabel }}
            </option>
        @endforeach
    </select>

    @if($helper && !$hasError)
        <div class="form-text">{{ $helper }}</div>
    @endif

    @if($hasError)
        <div class="invalid-feedback d-block">{{ $error }}</div>
    @endif
</div>

@once
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Select2 for searchable selects
        document.querySelectorAll('.select2-searchable').forEach(function(select) {
            $(select).select2({
                placeholder: $(select).data('placeholder') || 'Select...',
                allowClear: true,
                dir: 'ltr',
                theme: 'bootstrap-5',
                width: '100%'
            });
        });
    });
</script>
<style>
    .select2-container--bootstrap-5 .select2-selection {
        min-height: 38px;
        border-radius: 0.375rem;
        border-color: #dee2e6;
    }
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__rendered {
        padding: 0.175rem 0.75rem;
    }
    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        line-height: 38px;
        padding-left: 0.75rem;
    }
    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow {
        height: 36px;
    }
    .select2-container--bootstrap-5 .select2-dropdown {
        border-color: #dee2e6;
    }
</style>
@endpush
@endonce
