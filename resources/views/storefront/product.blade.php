<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="description" content="{{ $product->summary }}">
    <title>{{ $product->name }} | {{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('brand/brush-favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/css/homepage.css', 'resources/css/shop.css', 'resources/js/app.js'])
</head>
<body class="stage storefront-home storefront-shop" data-direction="timeless">
<a class="skip-link" href="#main">Skip to content</a>
@if ($sampleData)
    <p class="home-sample" role="status">Sample data. This demonstration product is not live inventory.</p>
@endif
<header class="site-header">
    <div class="site-header__bar">
        <a class="site-header__logo" href="{{ route('home') }}"><x-ui.logo :concept="$logo" alt="Thulika Hampers, home"/></a>
        <nav class="site-header__nav" aria-label="Main">
            <a class="nav-link" href="{{ route('shop.index') }}">Shop</a>
        </nav>
    </div>
</header>
<main id="main" class="c-section wrap shop-product">
    <p><a class="text-link" href="{{ route('shop.index') }}">Back to shop</a></p>
    <div class="c-split">
        <div class="shop-gallery">
            @forelse ($product->images as $image)
                <x-ui.catalog-picture :src="$image->url('full')" :alt="$image->alt_text" :width="$image->width" :height="$image->height" :eager="$loop->first"/>
            @empty
                <x-storefront.empty-state title="No photograph yet" text="A photograph will appear here after it is added."/>
            @endforelse
        </div>
        <div class="c-copy">
            <h1 class="home-heading__title">{{ $product->name }}</h1>
            @if ($product->is_demo)
                <x-ui.badge>Sample</x-ui.badge>
            @endif
            <p>{{ $product->summary }}</p>
            <x-ui.price :price="$card->price()" :previous="$card->previousPrice()"/>
            <p>{{ $card->availability->label() }}</p>
            @if ($product->is_customizable)
                <p>This hamper can be personalized later. Customization is not open yet.</p>
            @endif
            <p>{{ $product->description }}</p>
            <p class="text-small text-muted">Checkout is not available in this development catalogue.</p>
        </div>
    </div>
</main>
<x-storefront.footer :logo="$logo" :direction="\App\Modules\DesignSystem\Direction::Timeless"/>
</body>
</html>
