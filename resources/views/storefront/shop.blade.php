<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="description" content="Shop sample Thulika Hampers gifts. Demonstration products and prices.">
    <title>Shop | {{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('brand/brush-favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/css/homepage.css', 'resources/css/shop.css', 'resources/js/app.js'])
</head>
<body id="top" class="stage storefront-home storefront-shop" data-direction="timeless">
<a class="skip-link" href="#main">Skip to content</a>
@if ($sampleData)
    <p class="home-sample" role="status">Sample data. Products, prices and availability on this development shop are not a live catalogue.</p>
@endif
<header class="site-header">
    <div class="site-header__bar">
        <button class="icon-btn site-header__menu needs-js" type="button" data-open="mobile-nav" aria-haspopup="dialog" aria-label="Open menu"><x-ui.icon name="menu" size="24"/></button>
        <a class="site-header__logo" href="{{ route('home') }}"><x-ui.logo :concept="$logo" alt="Thulika Hampers, home"/></a>
        <nav class="site-header__nav" aria-label="Main">
            <a class="nav-link" href="{{ route('home') }}">Home</a>
            <a class="nav-link" href="{{ route('shop.index') }}">Shop</a>
        </nav>
        <div class="site-header__tools">
            <button class="icon-btn site-header__wide needs-js" type="button" data-open="search" aria-haspopup="dialog" aria-label="Search"><x-ui.icon name="search"/></button>
            <button class="icon-btn needs-js" type="button" data-open="bag" aria-haspopup="dialog" x-data x-bind:aria-label="$store.bag.label" aria-label="Open bag">
                <x-ui.icon name="shopping-bag"/>
            </button>
        </div>
    </div>
</header>

<main id="main" class="c-section wrap">
    <x-storefront.section-heading title="Shop hampers" text="Browse published gifts. Checkout is not open yet."/>

    <nav class="shop-nav" aria-label="Categories">
        <a class="shop-nav__link" href="{{ route('shop.index') }}" @if ($filters['category'] === '') aria-current="page" @endif>All gifts</a>
        @foreach ($categories as $category)
            <a class="shop-nav__link" href="{{ route('shop.index', ['category' => $category->slug]) }}" @if ($filters['category'] === $category->slug) aria-current="page" @endif>{{ $category->name }}</a>
        @endforeach
    </nav>
    <nav class="shop-nav" aria-label="Occasions">
        @foreach ($occasions as $occasion)
            <a class="shop-nav__link" href="{{ route('shop.index', ['occasion' => $occasion->slug]) }}" @if ($filters['occasion'] === $occasion->slug) aria-current="page" @endif>{{ $occasion->name }}</a>
        @endforeach
    </nav>

    <div class="shop-layout">
        <aside class="shop-filters" aria-label="Catalogue filters">
            @include('storefront.partials.shop-filters', ['idPrefix' => 'aside-'])
        </aside>

        <div>
            <div class="shop-toolbar">
                <p role="status">{{ $paginator->total() }} {{ \Illuminate\Support\Str::plural('gift', $paginator->total()) }}</p>
                <button class="btn btn--secondary needs-js shop-filters-open" type="button" data-open="shop-filters" aria-haspopup="dialog">Filters</button>
            </div>

            @if ($products->isEmpty())
                <x-storefront.empty-state title="No gifts match" text="Try another search, occasion or price range."/>
            @else
                <div class="card-grid">
                    @foreach ($products as $product)
                        <div data-card><x-ui.product-card :product="$product"/></div>
                    @endforeach
                </div>
                <nav class="shop-pagination" aria-label="Pagination">
                    @if ($paginator->onFirstPage())
                        <span>Previous</span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}">Previous</a>
                    @endif
                    <span>Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}">Next</a>
                    @else
                        <span>Next</span>
                    @endif
                </nav>
            @endif
        </div>
    </div>
</main>

<dialog class="drawer drawer--left" id="shop-filters" aria-label="Filters">
    <div class="drawer__head">
        <h2 class="text-heading">Filters</h2>
        <button class="icon-btn -mr-2.5" type="button" data-close aria-label="Close filters"><x-ui.icon name="x"/></button>
    </div>
    <div class="drawer__body py-6">
        @include('storefront.partials.shop-filters', ['idPrefix' => 'drawer-'])
    </div>
</dialog>

<x-storefront.footer :logo="$logo" :direction="\App\Modules\DesignSystem\Direction::Timeless"/>
<dialog class="drawer drawer--left" id="mobile-nav" aria-label="Menu">
    <div class="drawer__head">
        <x-ui.logo class="h-11 w-auto" :concept="$logo"/>
        <button class="icon-btn -mr-2.5" type="button" data-close aria-label="Close menu"><x-ui.icon name="x"/></button>
    </div>
    <div class="drawer__body grid content-start gap-6 py-6">
        <nav class="mobile-nav__links" aria-label="Mobile">
            <a href="{{ route('home') }}" data-close>Home<x-ui.icon name="arrow-right"/></a>
            <a href="{{ route('shop.index') }}" data-close>Shop<x-ui.icon name="arrow-right"/></a>
        </nav>
    </div>
</dialog>
<x-ui.bag-drawer/>
<x-ui.toasts/>
<x-ui.modal id="search" title="Search"><x-ui.search-bar id="shop-search" label="Shop" :action="route('shop.index')"/></x-ui.modal>
</body>
</html>
