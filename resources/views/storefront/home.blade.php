@php
    $catalog = json_encode(array_map(fn ($product) => $product->forBrowser(), [...$content->featured, ...$content->bestsellers]), JSON_THROW_ON_ERROR);
@endphp
<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="description" content="{{ $content->description }}">
    <meta property="og:title" content="{{ $content->title }}">
    <meta property="og:description" content="{{ $content->description }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ \App\Support\StorefrontImage::find('hero')->url(1200) }}">
    <title>{{ $content->title }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('brand/brush-favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/css/homepage.css', 'resources/js/app.js'])
</head>
<body id="top" class="stage storefront-home" data-direction="timeless" data-catalog="{{ $catalog }}">
<a class="skip-link" href="#main">Skip to content</a>
@if ($content->sampleData)
    <p class="home-sample" role="status">Sample data. Products, prices and availability on this development homepage are not a live catalogue.</p>
@else
    <p class="home-sample" role="status">Development catalogue. Checkout is not open yet.</p>
@endif
<x-storefront.announcement :text="$content->announcement"/>
<x-storefront.hero :logo="$logo"/>

<main id="main">
    <section class="c-section wrap" id="occasions">
        <x-storefront.section-heading title="Shop by occasion"/>
        @if ($content->occasions === [])
            <x-storefront.empty-state title="No occasions yet" text="Occasion collections will appear here when they are published."/>
        @else
            <div class="card-grid card-grid--occasions">
                @foreach ($content->occasions as $occasion)
                    <div data-rise><x-storefront.category-card :occasion="$occasion"/></div>
                @endforeach
            </div>
        @endif
    </section>

    <section class="c-section wrap" id="featured">
        <x-storefront.section-heading title="Featured hampers" text="Sample products and prices. Nothing on this page can be ordered yet."/>
        @if ($content->featured === [])
            <x-storefront.empty-state title="No featured hampers" text="The sample edit is empty."/>
        @else
            <div class="card-grid">
                @foreach ($content->featured as $product)
                    <div data-card data-rise id="{{ $product->slug }}"><x-ui.product-card :product="$product"/></div>
                @endforeach
            </div>
        @endif
    </section>

    <section class="c-band" id="gifts">
        <div class="c-section wrap">
            <x-storefront.section-heading title="Bestsellers" text="A curated demonstration edit. These are not sales figures."/>
            @if ($content->bestsellers === [])
                <x-storefront.empty-state title="No bestsellers" text="The sample edit is empty."/>
            @else
                <div class="card-grid">
                    @foreach ($content->bestsellers as $product)
                        <div data-card><x-ui.product-card :product="$product"/></div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section id="build">
        <div class="c-section wrap c-split">
            <div class="c-copy">
                <x-storefront.section-heading title="Build your own hamper" text="The hamper builder is not connected yet. These steps describe the intended experience."/>
                <ol class="c-steps">
                    @foreach ($content->hamperSteps as $step)
                        <li><strong>{{ $step['name'] }}</strong><span>{{ $step['note'] }}</span></li>
                    @endforeach
                </ol>
                <x-ui.button class="needs-js" x-data="soon" x-on:click="tell">Start building</x-ui.button>
            </div>
            <div class="c-box"><x-ui.gift-box/></div>
        </div>
    </section>

    <section class="c-section wrap c-split" id="personalised">
        <x-ui.picture name="story-pen" alt="Fountain pen writing on paper" sizes="(min-width: 56rem) 45vw, 90vw" data-reveal/>
        <div class="c-copy" x-data="monogram" data-fallback="Amma">
            <x-storefront.section-heading title="Personalised gifts" text="A name on the lid and a note in your own words. Names typed here stay in this browser and are not sent anywhere."/>
            <div class="gift-note"><p class="script">For <span x-text="shown">Amma</span>, with love</p></div>
            <div class="field needs-js c-field"><label class="field__label" for="c-name">Name on the note</label><input class="control" id="c-name" maxlength="16" autocomplete="off" placeholder="Amma" x-model="name"></div>
        </div>
    </section>

    @forelse ($content->collections as $index => $collection)
        <x-storefront.collection-feature :collection="$collection" :reverse="$index % 2 === 1"/>
    @empty
        <section class="c-section wrap">
            <x-storefront.empty-state title="No collections yet" text="Published collections will appear here."/>
        </section>
    @endforelse

    <x-storefront.promo-banner id="corporate" title="Corporate gifting" text="A place for client and team hampers. No corporate order can be submitted from this development page.">
        <x-ui.button variant="light" href="#enquiry">Ask about a custom hamper</x-ui.button>
    </x-storefront.promo-banner>

    <section class="c-section wrap" id="enquiry">
        <x-storefront.section-heading title="Custom hamper enquiry" text="This interface is a design preview. It does not collect a name, phone number, email or address, and nothing is sent or stored."/>
        <div class="home-enquiry">
            <p>Choose an occasion to see the sample collection. Enquiries open in a later milestone.</p>
            <ul class="home-enquiry__occasions">
                @foreach ($content->occasions as $occasion)
                    <li><a class="text-link" href="#{{ $occasion->slug }}">{{ $occasion->name }}</a></li>
                @endforeach
            </ul>
            <x-ui.button class="needs-js" x-data="toaster" data-text="Enquiries are not open yet. Nothing was sent." x-on:click="show">Enquiries are not open yet</x-ui.button>
        </div>
    </section>

    <section class="c-section wrap c-split" id="story">
        <div class="c-copy">
            <x-storefront.section-heading title="Our story"/>
            <x-ui.divider class="ml-0" :direction="$direction"/>
            <p>Thulika means a painter’s brush. We choose each gift with the same care, wrap it by hand and send it with your words inside.</p>
        </div>
        <x-ui.picture name="story-atelier" alt="Hands folding wrapping paper around a gift" sizes="(min-width: 56rem) 45vw, 90vw" data-reveal/>
    </section>

    <section class="c-section wrap" id="why">
        <x-storefront.section-heading title="Why choose Thulika Hampers" text="These notes describe the approved Design A direction. They are not verified customer claims."/>
        <div class="home-reasons">
            @foreach ($content->reasons as $reason)
                <article data-rise>
                    <h3>{{ $reason['title'] }}</h3>
                    <p>{{ $reason['text'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="c-section wrap">
        <x-storefront.section-heading title="From our table"/>
        <div class="c-gallery">
            @foreach ($content->gallery as $item)
                <x-ui.picture :name="$item['image']" :alt="$item['alt']" sizes="(min-width: 56rem) 20vw, 45vw"/>
            @endforeach
        </div>
    </section>
</main>

<span id="account" class="sr-only">Account pages open in a later milestone.</span>
<x-storefront.footer :logo="$logo" :direction="$direction"/>
<x-storefront.mobile-nav :logo="$logo"/>
<x-ui.bag-drawer/>
<x-ui.toasts/>
<x-ui.modal id="search" title="Search"><x-ui.search-bar id="header-search" label="Header" :action="route('shop.index')"/><p class="text-small text-muted">Search opens the shop. Demonstration products stay marked as samples.</p></x-ui.modal>
</body>
</html>
