@props(['items' => [], 'separator' => '/'])

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        @foreach($items as $index => $item)
            <li class="breadcrumb-item {{ $index === count($items) - 1 ? 'active' : '' }}">
                @if(isset($item['url']) && $index < count($items) - 1)
                    <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
                @else
                    {{ $item['label'] }}
                @endif
            </li>
        @endforeach
    </ol>
</nav>
