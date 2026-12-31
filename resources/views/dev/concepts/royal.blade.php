@php
    $nav = ['occasions' => 'Occasions', 'gifts' => 'Collections', 'build' => 'The Atelier', 'story' => 'Our House', 'corporate' => 'Corporate'];
    $numerals = ['I', 'II', 'III', 'IV'];
@endphp
<x-concept-page :concept="$concept" :content="$content" :clean="$clean">
<aside class="r-announce" aria-label="Announcement"><p><span aria-hidden="true">◆</span> {{ $content['announcement'] }} <span aria-hidden="true">◆</span></p></aside>

<header class="r-header" data-sticky>
    <div class="r-header__bar">
        <nav class="r-header__nav" aria-label="Main">
            @foreach (array_slice($nav, 0, 3) as $id => $text)<a href="#{{ $id }}">{{ $text }}</a>@endforeach
        </nav>
        <button class="icon-btn r-header__menu needs-js" type="button" data-open="menu" aria-haspopup="dialog" aria-label="Open menu"><x-ui.icon name="menu" size="24"/></button>
        <a class="r-header__logo" href="#top"><img src="{{ $concept->logo('wordmark', 'dark') }}" alt="Thulika Hampers, home" width="440" height="104"></a>
        <div class="r-header__end">
            <nav class="r-header__nav" aria-label="House">
                @foreach (array_slice($nav, 3) as $id => $text)<a href="#{{ $id }}">{{ $text }}</a>@endforeach
            </nav>
            @include('dev.concepts.shared.bag')
        </div>
    </div>
</header>

<main id="main">
    <section class="r-hero">
        <img class="r-spray r-spray--left" src="{{ Vite::asset('resources/images/art/royal-spray.svg') }}" alt="" width="520" height="760">
        <img class="r-spray r-spray--right" src="{{ Vite::asset('resources/images/art/royal-spray.svg') }}" alt="" width="520" height="760">
        <div class="r-hero__frame">
            <div class="r-hero__text">
                <p class="r-kicker">The House of Thulika</p>
                <h1>Gifts worthy <em>of a crown</em></h1>
                <p class="r-lede">Rare teas, hand-tempered chocolate and garden roses, presented in keepsake boxes and sealed in gold.</p>
                <div class="r-actions">
                    <a class="r-btn" href="#gifts">Enter the collection</a>
                    <a class="r-link" href="#build">Commission a hamper</a>
                </div>
            </div>
            <figure class="r-hero__art">
                <div class="r-arch"><x-ui.picture name="d-hero" alt="Emerald and black gift box tied with a gold satin ribbon in low light" sizes="(min-width: 60rem) 40vw, 90vw" eager/></div>
                <figcaption><img src="{{ $concept->logo('monogram', 'dark') }}" alt="" width="100" height="100"><span>The Emerald Heirloom<br><small>Signature edition</small></span></figcaption>
            </figure>
        </div>
        <svg class="r-ribbon" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true"><path pathLength="1" d="M0 70C240 10 420 120 720 60S1200 10 1440 70"/><path pathLength="1" d="M0 84C240 24 420 134 720 74S1200 24 1440 84"/></svg>
    </section>

    <section class="r-section r-occasions" id="occasions">
        <header class="r-head" data-enter><p class="r-kicker">For every ceremony</p><h2>Shop by occasion</h2><img src="{{ Vite::asset('resources/images/art/royal-crest.svg') }}" alt="" width="600" height="80" loading="lazy"></header>
        <div class="r-panels" data-enter>
            @foreach ($content['occasions'] as $i => $occasion)
                <a class="r-panel" href="#gifts">
                    <x-ui.picture :name="$occasion->image" :alt="$occasion->imageAlt" sizes="(min-width: 60rem) 35vw, 50vw"/>
                    <span class="r-panel__text"><span class="r-numeral">{{ $numerals[$i] }}</span><span class="r-panel__name">{{ $occasion->name }}</span><span class="r-panel__line">{{ $occasion->line }}</span></span>
                </a>
            @endforeach
        </div>
    </section>

    <section class="r-section r-dark" id="gifts">
        <header class="r-head" data-enter><p class="r-kicker">Most treasured</p><h2>The bestseller collection</h2><p class="r-sample">Sample products and prices for this preview</p></header>
        <div class="r-cards">
            @foreach ($content['products'] as $product)
                <article class="r-card" data-enter data-card>
                    <div class="r-card__media">
                        <x-ui.picture :name="$product->image" :alt="$product->imageAlt" sizes="(min-width: 64rem) 22vw, (min-width: 40rem) 45vw, 80vw"/>
                        @if ($product->badge)<span class="r-card__seal">{{ $product->badge }}</span>@endif
                        <x-ui.wishlist-button class="r-card__wish" :slug="$product->slug" :name="$product->name"/>
                    </div>
                    <div class="r-card__body">
                        <h3>{{ $product->name }}</h3>
                        <p>{{ $product->summary }}</p>
                        <p class="r-card__price">{{ $product->price() }}</p>
                        @include('dev.concepts.shared.add', ['class' => 'r-btn r-btn--line'])
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="r-section r-build" id="build" x-data="cycle" data-size="4">
        <div class="r-build__art" data-enter>
            <x-ui.picture name="d-build" alt="An open wooden box filled with assorted teas" sizes="(min-width: 60rem) 45vw, 90vw"/>
            <img class="r-corner" src="{{ Vite::asset('resources/images/art/royal-corner.svg') }}" alt="" width="300" height="300" loading="lazy">
            <img class="r-corner r-corner--end" src="{{ Vite::asset('resources/images/art/royal-corner.svg') }}" alt="" width="300" height="300" loading="lazy">
        </div>
        <div class="r-build__text" data-enter>
            <p class="r-kicker">The Atelier</p>
            <h2>Build your own hamper</h2>
            <p>Compose a gift in four movements. Our artisans assemble it by hand and seal it with the house crest.</p>
            <ol class="r-steps">
                @foreach ($content['hamper'] as $i => $step)
                    <li x-bind:data-on="is({{ $i }})">
                        <button type="button" x-on:click="show({{ $i }})" x-bind:aria-pressed="is({{ $i }})"><span class="r-numeral">{{ $numerals[$i] }}</span><span><strong>{{ $step['name'] }}</strong><small>{{ $step['note'] }}</small></span></button>
                    </li>
                @endforeach
            </ol>
            <button class="r-btn r-btn--dark" type="button" x-data="soon" x-on:click="tell">Begin your commission</button>
        </div>
    </section>

    <section class="r-section r-forest r-personal" id="personal" x-data="monogram" data-fallback="Isabella">
        <div data-enter>
            <p class="r-kicker">Personalised gifts</p>
            <h2>Your name, <em>pressed in gold</em></h2>
            <p>Monograms are foil-stamped onto lids, ribbons and leather tags. Try a name to see the crest.</p>
            <div class="r-field needs-js"><label for="r-name">Name to emboss</label><input id="r-name" type="text" maxlength="18" autocomplete="off" placeholder="Isabella" x-model="name"></div>
        </div>
        <div class="r-crest" data-enter>
            <div class="r-crest__shield"><span x-text="initial" aria-hidden="true">I</span></div>
            <p class="r-crest__name" x-text="shown" aria-live="polite">Isabella</p>
            <p class="r-kicker">House edition</p>
        </div>
    </section>

    <section class="r-section r-story" id="story">
        <div class="r-story__art" data-enter>
            <x-ui.picture name="d-story" alt="An artisan tying a ribbon around a gift" sizes="(min-width: 60rem) 40vw, 90vw"/>
            <x-ui.picture class="r-story__inset" name="d-personal" alt="Fountain pen writing on paper" sizes="20vw"/>
        </div>
        <div class="r-story__text" data-enter>
            <p class="r-kicker">Our house</p>
            <h2>An old art, <em>kept by hand</em></h2>
            <p class="r-dropcap">Thulika takes its name from the painter’s brush. Every hamper begins the same way a painting does: with attention. We source from small growers and makers, then compose each box as a single, considered gesture.</p>
            <dl class="r-facts"><div><dt>60</dt><dd>Makers</dd></div><div><dt>4</dt><dd>Hands per box</dd></div><div><dt>1</dt><dd>Seal in gold</dd></div></dl>
        </div>
    </section>

    <section class="r-corporate" id="corporate">
        <x-ui.picture name="d-corporate" alt="A group of emerald gift boxes with gold ribbons" sizes="100vw"/>
        <div class="r-corporate__card" data-enter>
            <p class="r-kicker">Corporate gifting</p>
            <h2>Hospitality at scale</h2>
            <p>Crested hampers for clients and teams, with a dedicated concierge from first sketch to final delivery.</p>
            <ul><li>Bespoke branding in foil</li><li>From 25 to 2,500 hampers</li><li>Scheduled multi-city delivery</li></ul>
            <button class="r-btn" type="button" x-data="soon" x-on:click="tell">Request a consultation</button>
        </div>
    </section>

    <section class="r-section r-quotes" x-data="cycle" data-size="3" aria-labelledby="r-quotes">
        <img src="{{ $concept->logo('monogram', 'light') }}" alt="" width="100" height="100" loading="lazy">
        <h2 class="r-kicker" id="r-quotes">Words from our patrons</h2>
        <div class="r-quotes__list" aria-live="polite">
            @foreach ($content['testimonials'] as $i => $t)
                <figure x-show="is({{ $i }})"><blockquote>“{{ $t['quote'] }}”</blockquote><figcaption>{{ $t['name'] }} · {{ $t['detail'] }}</figcaption></figure>
            @endforeach
        </div>
        <div class="r-quotes__nav needs-js">
            <button class="icon-btn" type="button" x-on:click="previous" aria-label="Previous testimonial"><x-ui.icon name="arrow-left"/></button>
            <span x-text="position">1 / 3</span>
            <button class="icon-btn" type="button" x-on:click="next" aria-label="Next testimonial"><x-ui.icon name="arrow-right"/></button>
        </div>
        <p class="r-sample">Sample testimonials</p>
    </section>

    <section class="r-gallery" aria-labelledby="r-gallery">
        <h2 id="r-gallery">Life at the house</h2>
        <div class="r-gallery__row">
            @foreach ($content['gallery'] as $g)<x-ui.picture :name="$g['image']" :alt="$g['alt']" sizes="(min-width: 60rem) 20vw, 50vw" data-enter/>@endforeach
        </div>
    </section>
</main>

<footer class="r-footer">
    <img class="r-footer__crest" src="{{ Vite::asset('resources/images/art/royal-crest.svg') }}" alt="" width="600" height="80" loading="lazy">
    <img class="r-footer__logo" src="{{ $concept->logo('wordmark', 'dark') }}" alt="Thulika Hampers" width="440" height="104" loading="lazy">
    <div class="r-footer__cols">
        @foreach (['Collections' => ['gifts' => 'Bestsellers', 'occasions' => 'Occasions', 'build' => 'The Atelier'], 'Services' => ['personal' => 'Personalisation', 'corporate' => 'Corporate gifting'], 'The House' => ['story' => 'Our story', 'top' => 'Return to top']] as $title => $links)
            <div><h2>{{ $title }}</h2><ul>@foreach ($links as $id => $text)<li><a href="#{{ $id }}">{{ $text }}</a></li>@endforeach</ul></div>
        @endforeach
    </div>
    <p class="r-footer__legal">© {{ date('Y') }} Thulika Hampers. Design preview D with sample content and placeholder photography.</p>
</footer>

<dialog class="menu-panel r-menu" id="menu" aria-label="Menu">
    <button class="icon-btn r-menu__close" type="button" data-close aria-label="Close menu"><x-ui.icon name="x" size="24"/></button>
    <img src="{{ $concept->logo('monogram', 'dark') }}" alt="" width="100" height="100">
    <nav aria-label="Mobile">@foreach ($nav as $id => $text)<a href="#{{ $id }}" data-close>{{ $text }}</a>@endforeach</nav>
</dialog>
</x-concept-page>
