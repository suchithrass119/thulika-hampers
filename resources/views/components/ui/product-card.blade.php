@props(['product', 'level' => 'h3', 'eager' => false])

@php($canOrder = $product->availability->canBeOrdered())

<article {{ $attributes->class('product-card') }}>
    <div class="product-card__media">
        @if ($product->imageUrl)
            <x-ui.catalog-picture :src="$product->imageUrl" :alt="$product->imageAlt" sizes="(min-width: 64rem) 22rem, (min-width: 40rem) 45vw, 90vw" :eager="$eager"/>
            @if ($product->detailImageUrl)
                <x-ui.catalog-picture class="product-card__detail" :src="$product->detailImageUrl" alt="" sizes="(min-width: 64rem) 22rem, (min-width: 40rem) 45vw, 90vw"/>
            @endif
        @else
            <x-ui.picture :name="$product->image" :alt="$product->imageAlt" sizes="(min-width: 64rem) 22rem, (min-width: 40rem) 45vw, 90vw"/>
            <x-ui.picture class="product-card__detail" :name="$product->detailImage" alt="" sizes="(min-width: 64rem) 22rem, (min-width: 40rem) 45vw, 90vw"/>
        @endif
        @if ($product->badge)
            <div class="product-card__badge"><x-ui.badge>{{ $product->badge }}</x-ui.badge></div>
        @endif
        <x-ui.wishlist-button class="product-card__wish" :slug="$product->slug" :name="$product->name"/>
    </div>
    <div class="product-card__body">
        <{{ $level }} class="product-card__name"><a href="{{ $product->url() }}">{{ $product->name }}</a></{{ $level }}>
        <p class="text-small text-muted">{{ $product->summary }}</p>
        <x-ui.price :price="$product->price()" :previous="$product->previousPrice()"/>
        <p class="text-label text-muted">{{ $product->availability->label() }}</p>
        @if ($product->customizable)
            <p class="text-label">Customizable</p>
        @endif
    </div>
    <div class="product-card__action needs-js">
        <x-ui.button class="btn--small btn--wide" variant="secondary" :disabled="! $canOrder" aria-label="{{ ($canOrder ? 'Add to bag: ' : 'Sold out: ').$product->name }}" x-data="addToBag" data-slug="{{ $product->slug }}" x-on:click="add">{{ $canOrder ? 'Add to bag' : 'Sold out' }}</x-ui.button>
    </div>
</article>
