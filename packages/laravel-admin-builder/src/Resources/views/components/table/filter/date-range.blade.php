@props([
    'filter',
    'tableId',
    'currentValue' => null
])

@php
    $name = "filter_{$tableId}_{$filter->getName()}";
    $value = $currentValue ?? $filter->getDefaultValue();
    $from = $value['from'] ?? '';
    $to = $value['to'] ?? '';
@endphp

<div class="col-12 col-md-auto mb-2">
    <label class="form-label fw-semibold small text-muted">{{ $filter->getLabel() }}</label>
    <div class="d-flex gap-2">
        <input type="date"
               name="{{ $name }}[from]"
               value="{{ $from }}"
               placeholder="From"
               class="form-control form-control-sm">
        <span class="align-self-center text-muted">to</span>
        <input type="date"
               name="{{ $name }}[to]"
               value="{{ $to }}"
               placeholder="To"
               class="form-control form-control-sm">
    </div>
    @if($filter->getHelpText())
        <small class="form-text text-muted">{{ $filter->getHelpText() }}</small>
    @endif
</div>
