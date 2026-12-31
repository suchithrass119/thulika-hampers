{{-- Standalone homepage for A, B and C, assembled from their original components. --}}
@php
    $direction = $concept->direction();
    $logo = $direction->suggestedLogo();
@endphp
<x-concept-page :concept="$concept" :content="$content" :clean="$clean">
<aside class="c-announce" aria-label="Announcement">{{ $content['announcement'] }}</aside>
<main id="main">
    @include("dev.heroes.{$direction->value}", ['level' => 'h1', 'id' => 'main-hero', 'navLabel' => 'Main'])

    <section class="c-section wrap" id="occasions">
        <h2>Shop by occasion</h2>
        <div class="card-grid card-grid--occasions">
            @foreach ($content['occasions'] as $occasion)<x-ui.occasion-card :occasion="$occasion"/>@endforeach
        </div>
    </section>

    <section class="c-section wrap" id="gifts">
        <h2>Bestsellers</h2>
        <p class="c-note">All products and prices are samples.</p>
        <div class="card-grid">
            @foreach ($content['products'] as $product)<div data-card><x-ui.product-card :product="$product"/></div>@endforeach
        </div>
    </section>

    <section class="c-band" id="build">
        <div class="c-section wrap c-split">
            <div class="c-copy">
                <h2>Build your own hamper</h2>
                <ol class="c-steps">@foreach ($content['hamper'] as $step)<li><strong>{{ $step['name'] }}</strong><span>{{ $step['note'] }}</span></li>@endforeach</ol>
                <x-ui.button x-data="soon" x-on:click="tell">Start building</x-ui.button>
            </div>
            <div class="c-box"><x-ui.gift-box/></div>
        </div>
    </section>

    <section class="c-section wrap c-split">
        <x-ui.picture name="story-pen" alt="Fountain pen writing on paper" sizes="(min-width: 56rem) 45vw, 90vw"/>
        <div class="c-copy" x-data="monogram" data-fallback="Amma">
            <h2>Personalised gifts</h2>
            <p>A name on the lid and a note in your own words.</p>
            <div class="gift-note"><p class="script">For <span x-text="shown">Amma</span>, with love</p></div>
            <div class="field needs-js c-field"><label class="field__label" for="c-name">Name on the note</label><input class="control" id="c-name" maxlength="16" autocomplete="off" placeholder="Amma" x-model="name"></div>
        </div>
    </section>

    <section class="c-section wrap c-split" id="story">
        <div class="c-copy">
            <h2>Our story</h2>
            <x-ui.divider class="ml-0" :direction="$direction"/>
            <p>Thulika means a painter’s brush. We choose each gift with the same care, wrap it by hand and send it with your words inside.</p>
        </div>
        <x-ui.picture name="story-atelier" alt="Hands folding wrapping paper around a gift" sizes="(min-width: 56rem) 45vw, 90vw"/>
    </section>

    <section class="c-band c-band--deep on-deep" id="corporate">
        <div class="c-section wrap c-copy c-center">
            <h2>Corporate gifting</h2>
            <p>Thoughtful hampers for clients and teams, delivered on the day you choose.</p>
            <x-ui.button variant="light" x-data="soon" x-on:click="tell">Plan an order</x-ui.button>
        </div>
    </section>

    <section class="c-section wrap">
        <h2>Kind words</h2>
        <p class="c-note">Sample testimonials.</p>
        <div class="c-quotes">
            @foreach ($content['testimonials'] as $t)<figure><blockquote>“{{ $t['quote'] }}”</blockquote><figcaption>{{ $t['name'] }}, {{ $t['detail'] }}</figcaption></figure>@endforeach
        </div>
    </section>

    <section class="c-section wrap">
        <h2>From our table</h2>
        <div class="c-gallery">@foreach ($content['gallery'] as $g)<x-ui.picture :name="$g['image']" :alt="$g['alt']" sizes="(min-width: 56rem) 20vw, 45vw"/>@endforeach</div>
    </section>
</main>
<x-ui.site-footer :logo="$logo" :direction="$direction"/>
<x-ui.mobile-nav :logo="$logo"/>
<x-ui.modal id="search" title="Search"><x-ui.search-bar id="header-search" label="Header" x-on:submit.prevent=""/><p class="text-small text-muted">Search is connected in a later milestone.</p></x-ui.modal>
</x-concept-page>
