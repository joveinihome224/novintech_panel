@props([
    'filter',
    'tableId',
    'currentValue' => null
])

@php
    $name = "filter_{$tableId}_{$filter->getName()}";
    $value = $currentValue ?? $filter->getDefaultValue();
    $minValue = is_array($value) ? ($value['min'] ?? '') : '';
    $maxValue = is_array($value) ? ($value['max'] ?? '') : '';
    $step = ($filter->integer ?? false) ? '1' : 'any';
@endphp

<div class="col-12 col-md-auto mb-2">
    <label class="form-label fw-semibold small text-muted">{{ $filter->getLabel() }}</label>
    <div class="d-flex gap-2">
        <input type="number"
               name="{{ $name }}[min]"
               value="{{ $minValue }}"
               placeholder="Min"
               class="form-control form-control-sm"
               step="{{ $step }}">
        <span class="align-self-center text-muted">-</span>
        <input type="number"
               name="{{ $name }}[max]"
               value="{{ $maxValue }}"
               placeholder="Max"
               class="form-control form-control-sm"
               step="{{ $step }}">
    </div>
    @if($filter->getHelpText())
        <small class="form-text text-muted">{{ $filter->getHelpText() }}</small>
    @endif
</div>
