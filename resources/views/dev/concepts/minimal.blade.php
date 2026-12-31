@php($nav = ['gifts' => 'Shop', 'occasions' => 'Occasions', 'build' => 'Compose', 'corporate' => 'Business'])
<x-concept-page :concept="$concept" :content="$content" :clean="$clean">
<aside class="m-announce" aria-label="Announcement"><p>{{ $content['announcement'] }}</p><a href="#gifts">Shop now</a></aside>

<header class="m-header" data-sticky>
    <a class="m-header__logo" href="#top"><img src="{{ $concept->logo() }}" alt="Thulika Hampers, home" width="420" height="80"></a>
    <nav class="m-header__nav" aria-label="Main">
        @foreach ($nav as $id => $text)<a href="#{{ $id }}">{{ $text }}</a>@endforeach
    </nav>
    <div class="m-header__end">
        <button class="m-textbtn m-header__menu needs-js" type="button" data-open="menu" aria-haspopup="dialog">Menu</button>
        @include('dev.concepts.shared.bag', ['bagClass' => 'm-textbtn m-bag', 'bagText' => 'Bag'])
    </div>
</header>

<main id="main">
    <section class="m-hero">
        <h1><span>Give less,</span> <span><em>give better.</em></span></h1>
        <div class="m-hero__side">
            <p>Considered objects for the people who matter. Chosen slowly, packed simply, delivered with care.</p>
            <a class="m-btn" href="#gifts">Shop the edit <x-ui.icon name="arrow-right" size="18"/></a>
        </div>
        <figure class="m-hero__art">
            <x-ui.picture name="e-hero" alt="Two ivory gift boxes with taupe and charcoal ribbon in soft daylight" sizes="(min-width: 60rem) 75vw, 100vw" eager/>
            <figcaption><span>01</span> The Essential Edit</figcaption>
        </figure>
    </section>

    <section class="m-section m-index" id="occasions" x-data="cycle" data-size="4">
        <div class="m-index__list">
            <h2 class="m-label">Occasions</h2>
            <ul>
                @foreach ($content['occasions'] as $i => $occasion)
                    <li>
                        <a href="#gifts" x-on:mouseenter="show({{ $i }})" x-on:focus="show({{ $i }})" x-bind:data-on="is({{ $i }})">
                            <span class="m-index__no">0{{ $i + 1 }}</span>
                            <span class="m-index__name">{{ $occasion->name }}</span>
                            <span class="m-index__count">{{ $occasion->line }}</span>
                            <x-ui.picture class="m-index__thumb" :name="$occasion->image" alt="" sizes="96px"/>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="m-index__stage">
            @foreach ($content['occasions'] as $i => $occasion)
                <x-ui.picture :name="$occasion->image" :alt="$occasion->imageAlt" sizes="40vw" x-bind:data-on="is({{ $i }})"/>
            @endforeach
        </div>
    </section>

    <section class="m-section" id="gifts">
        <header class="m-head">
            <h2>Bestsellers</h2>
            <p>Four objects our customers return to. <span class="m-sample">Sample products and prices.</span></p>
        </header>
        <div class="m-grid">
            @foreach ($content['products'] as $i => $product)
                <article class="m-card" data-enter data-card>
                    <div class="m-card__media">
                        <x-ui.picture :name="$product->image" :alt="$product->imageAlt" sizes="(min-width: 60rem) 40vw, 90vw"/>
                        @if ($product->badge)<span class="m-card__tag">{{ $product->badge }}</span>@endif
                        <x-ui.wishlist-button class="m-card__wish" :slug="$product->slug" :name="$product->name"/>
                        @include('dev.concepts.shared.add', ['class' => 'm-card__add'])
                    </div>
                    <div class="m-card__body">
                        <h3>{{ $product->name }}</h3>
                        <p class="m-card__price">{{ $product->price() }}</p>
                        <p class="m-card__sum">{{ $product->summary }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="m-build" id="build" x-data="picker" data-start="tea,candle">
        <div class="m-build__text" data-enter>
            <p class="m-label">Build your own hamper</p>
            <h2>Compose <em>your own.</em></h2>
            <p>Pick up to four objects. We handle the box, the wrapping and the note.</p>
            <div class="m-chips" role="group" aria-label="Hamper contents">
                @foreach (['tea' => 'Jasmine tea', 'candle' => 'Beeswax candle', 'cup' => 'Ceramic cup', 'linen' => 'Linen throw', 'honey' => 'Wild honey', 'soap' => 'Olive soap'] as $key => $text)
                    <button type="button" x-on:click="toggle('{{ $key }}')" x-bind:aria-pressed="has('{{ $key }}')">{{ $text }}</button>
                @endforeach
            </div>
            <div class="m-build__foot">
                <span x-text="summary" aria-live="polite">2 of 4 chosen</span>
                <button class="m-btn m-btn--light" type="button" x-data="soon" x-on:click="tell">Continue <x-ui.icon name="arrow-right" size="18"/></button>
            </div>
        </div>
        <div class="m-build__box" aria-hidden="true">
            @foreach (['tea' => 'Tea', 'candle' => 'Candle', 'cup' => 'Cup', 'linen' => 'Linen', 'honey' => 'Honey', 'soap' => 'Soap'] as $key => $text)
                <span x-show="has('{{ $key }}')" x-cloak>{{ $text }}</span>
            @endforeach
        </div>
    </section>

    <section class="m-section m-personal" id="personal" x-data="monogram" data-fallback="Aarav">
        <div class="m-personal__tag" data-enter>
            <span class="m-personal__hole"></span>
            <span class="m-label">For</span>
            <p x-text="shown" aria-live="polite">Aarav</p>
        </div>
        <div class="m-personal__text" data-enter>
            <p class="m-label">Personalised gifts</p>
            <h2>Make it <em>theirs.</em></h2>
            <p>Blind embossing, engraving and letterpress notes. Quiet details that last longer than the wrapping.</p>
            <div class="m-field needs-js"><label for="m-name">Type a name</label><input id="m-name" type="text" maxlength="14" autocomplete="off" placeholder="Aarav" x-model="name"></div>
        </div>
    </section>

    <section class="m-story" id="story">
        <div class="m-section m-story__text">
            <h2 class="m-label">Our story</h2>
            <p class="m-statement" data-enter>We started Thulika with one belief: a good gift needs fewer things, chosen with more care.</p>
            <div class="m-story__cols" data-enter>
                <p>We work directly with potters, chandlers and tea growers. Each object is tested in our studio before it earns a place in the edit.</p>
                <p>Packaging is paper, linen and cotton. Nothing plastic, nothing wasted, nothing you would throw away.</p>
            </div>
        </div>
        <x-ui.picture class="m-story__wide" name="e-story" alt="Morning light falling across a wooden table with dried flowers" sizes="100vw" data-enter/>
    </section>

    <section class="m-section m-corporate" id="corporate">
        <x-ui.picture name="e-corporate" alt="Rows of matching gift boxes prepared for a team" sizes="(min-width: 60rem) 55vw, 100vw" data-enter/>
        <div class="m-corporate__text" data-enter>
            <p class="m-label">Corporate gifting</p>
            <h2>For teams <em>of any size.</em></h2>
            <dl>
                <div><dt>Minimum order</dt><dd>20 boxes</dd></div>
                <div><dt>Lead time</dt><dd>10 days</dd></div>
                <div><dt>Branding</dt><dd>Embossed sleeve</dd></div>
                <div><dt>Delivery</dt><dd>Individual addresses</dd></div>
            </dl>
            <button class="m-btn" type="button" x-data="soon" x-on:click="tell">Talk to us <x-ui.icon name="arrow-right" size="18"/></button>
        </div>
    </section>

    <section class="m-section m-quotes" x-data="cycle" data-size="3" aria-labelledby="m-quotes">
        <h2 class="m-label" id="m-quotes">What people say</h2>
        <div aria-live="polite" class="m-quotes__list">
            @foreach ($content['testimonials'] as $i => $t)
                <blockquote x-show="is({{ $i }})">{{ $t['quote'] }}</blockquote>
            @endforeach
        </div>
        <div class="m-quotes__tabs">
            @foreach ($content['testimonials'] as $i => $t)
                <button type="button" x-on:click="show({{ $i }})" x-bind:aria-pressed="is({{ $i }})"><strong>{{ $t['name'] }}</strong><span>{{ $t['detail'] }}</span></button>
            @endforeach
        </div>
        <p class="m-sample">Sample testimonials.</p>
    </section>

    <section class="m-gallery" aria-labelledby="m-gallery">
        <header class="m-head m-gallery__head">
            <h2 id="m-gallery">At home</h2>
            <div class="m-gallery__nav needs-js">
                <button class="icon-btn" type="button" data-scroll="m-row" data-step="-1" aria-label="Previous images"><x-ui.icon name="arrow-left"/></button>
                <button class="icon-btn" type="button" data-scroll="m-row" data-step="1" aria-label="Next images"><x-ui.icon name="arrow-right"/></button>
            </div>
        </header>
        <div class="m-row" id="m-row" tabindex="0" role="group" aria-label="Lifestyle gallery">
            @foreach ($content['gallery'] as $i => $g)
                <figure><x-ui.picture :name="$g['image']" :alt="$g['alt']" sizes="(min-width: 60rem) 35vw, 80vw"/><figcaption>0{{ $i + 1 }} — {{ $g['alt'] }}</figcaption></figure>
            @endforeach
        </div>
    </section>
</main>

<footer class="m-footer">
    <div class="m-footer__top">
        <p>Fewer things.<br><em>Better given.</em></p>
        @foreach (['Shop' => ['gifts' => 'Bestsellers', 'occasions' => 'Occasions', 'build' => 'Compose'], 'Services' => ['personal' => 'Personalise', 'corporate' => 'Business'], 'About' => ['story' => 'Our story', 'top' => 'Back to top']] as $title => $links)
            <div><h2>{{ $title }}</h2><ul>@foreach ($links as $id => $text)<li><a href="#{{ $id }}">{{ $text }}</a></li>@endforeach</ul></div>
        @endforeach
    </div>
    <p class="m-footer__word" aria-hidden="true">thulika</p>
    <p class="m-footer__legal"><span>© {{ date('Y') }} Thulika Hampers</span><span>Design preview E. Sample content and placeholder photography.</span></p>
</footer>

<dialog class="menu-panel m-menu" id="menu" aria-label="Menu">
    <div class="m-menu__bar"><img src="{{ $concept->logo() }}" alt="Thulika Hampers" width="420" height="80"><button class="m-textbtn" type="button" data-close>Close</button></div>
    <nav aria-label="Mobile">
        @foreach ($nav + ['personal' => 'Personalise', 'story' => 'Our story'] as $id => $text)<a href="#{{ $id }}" data-close>{{ $text }}<x-ui.icon name="arrow-up-right"/></a>@endforeach
    </nav>
</dialog>
</x-concept-page>
