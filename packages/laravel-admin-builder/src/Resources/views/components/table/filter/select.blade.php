@props([
    'filter',
    'tableId',
    'currentValue' => null,
    'options' => [],
    'placeholder' => 'All',
    'multiple' => false
])

@php
    $name = "filter_{$tableId}_{$filter->getName()}";
    $value = $currentValue ?? $filter->getDefaultValue();
    $multipleAttr = $multiple ? 'multiple' : '';
    $nameSuffix = $multiple ? '[]' : '';
    $selectId = $filter->getName() . '_' . uniqid();
@endphp

<div class="col-12 col-md-auto mb-2">
    <label class="form-label fw-semibold small text-muted">{{ $filter->getLabel() }}</label>
    <select name="{{ $name }}{{ $nameSuffix }}"
            id="{{ $selectId }}"
            class="form-select form-select-sm filter-select"
            {{ $multipleAttr }}
            data-placeholder="{{ $placeholder }}">
        <option value="">{{ $placeholder }}</option>
        @foreach($options as $key => $label)
            <option value="{{ $key }}" {{ ($value == $key || (is_array($value) && in_array($key, $value))) ? 'selected' : '' }}>
                {{ $label }}
            </option>
        @endforeach
    </select>
    @if($filter->getHelpText())
        <small class="form-text text-muted">{{ $filter->getHelpText() }}</small>
    @endif
</div>
