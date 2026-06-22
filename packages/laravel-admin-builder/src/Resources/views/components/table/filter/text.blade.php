@props([
    'filter',
    'tableId',
    'currentValue' => null,
    'placeholder' => 'Search...',
    'type' => 'text'
])

@php
    $name = "filter_{$tableId}_{$filter->getName()}";
    $value = $currentValue ?? $filter->getDefaultValue();
@endphp

<div class="col-12 col-md-auto mb-2">
    <label class="form-label fw-semibold small text-muted">{{ $filter->getLabel() }}</label>
    <input type="{{ $type }}"
           name="{{ $name }}"
           value="{{ $value }}"
           placeholder="{{ $placeholder }}"
           class="form-control form-control-sm">
    @if($filter->getHelpText())
        <small class="form-text text-muted">{{ $filter->getHelpText() }}</small>
    @endif
</div>
