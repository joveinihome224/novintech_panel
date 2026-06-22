@props(['tabs' => [], 'active' => null, 'variant' => 'tabs'])

@php
    $active = $active ?? array_key_first($tabs);
    $navClass = $variant === 'pills' ? 'nav-pills' : 'nav-tabs';
@endphp

<div x-data="{ active: '{{ $active }}' }">
    <ul class="nav {{ $navClass }}" role="tablist">
        @foreach($tabs as $key => $tab)
            <li class="nav-item" role="presentation">
                <button class="nav-link"
                        :class="{ 'active': active === '{{ $key }}' }"
                        @click="active = '{{ $key }}'"
                        type="button"
                        role="tab">
                    @if(isset($tab['icon']))
                        <i class="{{ $tab['icon'] }}"></i>
                    @endif
                    {{ $tab['label'] }}
                </button>
            </li>
        @endforeach
    </ul>

    <div class="tab-content mt-3">
        @foreach($tabs as $key => $tab)
            <div class="tab-pane fade"
                 :class="{ 'show active': active === '{{ $key }}' }"
                 role="tabpanel">
                {{ $tab['content'] ?? '' }}
            </div>
        @endforeach
    </div>
</div>
