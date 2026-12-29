@props(['price', 'previous' => null, 'from' => false])

<span {{ $attributes->class('price') }}>
    @if ($from)<span class="font-normal">From</span>@endif
    @if ($previous)<span class="sr-only">Price now</span>@endif
    <span>{{ $price }}</span>
    @if ($previous)<span class="sr-only">Before</span> <s>{{ $previous }}</s>@endif
</span>
