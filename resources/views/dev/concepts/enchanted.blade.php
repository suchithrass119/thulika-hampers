@php
    $nav = ['occasions' => 'Occasions', 'gifts' => 'Gift stories', 'build' => 'Create a box', 'personal' => 'Keepsakes', 'story' => 'Our garden'];
    $art = fn (string $name): string => Vite::asset("resources/images/art/garden-{$name}.webp");
@endphp
<x-concept-page :concept="$concept" :content="$content" :clean="$clean">
<aside class="f-announce" aria-label="Announcements" x-data="cycle" data-size="3">
    <button class="icon-btn needs-js" type="button" x-on:click="previous" aria-label="Previous announcement"><x-ui.icon name="arrow-left" size="16"/></button>
    <div aria-live="polite">
        <p x-show="is(0)">{{ $content['announcement'] }}</p>
        <p x-show="is(1)" x-cloak>Hand-tied posies leave the garden every morning</p>
        <p x-show="is(2)" x-cloak>Design preview with sample products and prices</p>
    </div>
    <button class="icon-btn needs-js" type="button" x-on:click="next" aria-label="Next announcement"><x-ui.icon name="arrow-right" size="16"/></button>
</aside>

<header class="f-header" data-sticky>
    <div class="f-header__pill">
        <a class="f-header__logo" href="#top"><img src="{{ $concept->logo() }}" alt="Thulika Hampers, home" width="380" height="108"></a>
        <nav class="f-header__nav" aria-label="Main">
            @foreach ($nav as $id => $text)<a href="#{{ $id }}">{{ $text }}</a>@endforeach
        </nav>
        <div class="f-header__end">
            @include('dev.concepts.shared.bag')
            <button class="icon-btn f-header__menu needs-js" type="button" data-open="menu" aria-haspopup="dialog" aria-label="Open menu"><x-ui.icon name="menu" size="22"/></button>
        </div>
    </div>
</header>

<main id="main">
    <section class="f-hero">
        <div class="f-petals" aria-hidden="true">@for ($i = 0; $i < 9; $i++)<i></i>@endfor</div>
        <div class="f-hero__bloom f-hero__bloom--a"><x-ui.picture name="f-hero" alt="Blush garden roses in soft morning light" sizes="(min-width: 60rem) 30vw, 70vw" eager/></div>
        <div class="f-hero__text">
            <p class="f-script">Once upon a morning</p>
            <h1>Where every gift <em>comes into bloom</em></h1>
            <p class="f-lede">Garden roses, sugared petals and whispered notes, gathered into boxes that feel like a love letter.</p>
            <div class="f-actions">
                <a class="f-btn" href="#gifts">Wander the garden</a>
                <a class="f-btn f-btn--soft" href="#build">Create a box</a>
            </div>
        </div>
        <div class="f-hero__bloom f-hero__bloom--b"><x-ui.picture name="f-hero2" alt="A lilac bloom glowing in hazy light" sizes="(min-width: 60rem) 24vw, 50vw" eager/></div>
        <div class="f-hero__bloom f-hero__bloom--c"><x-ui.picture name="f-hero3" alt="" sizes="14vw"/></div>
        <img class="f-hero__art" src="{{ $art('bouquet') }}" alt="" width="700" height="700">
    </section>

    <section class="f-section f-occasions" id="occasions">
        <header class="f-head" data-enter><p class="f-script">What shall we celebrate?</p><h2>A path for every occasion</h2></header>
        <div class="f-path">
            @foreach ($content['occasions'] as $occasion)
                <a class="f-bloom" href="#gifts" data-enter>
                    <x-ui.picture :name="$occasion->image" :alt="$occasion->imageAlt" sizes="(min-width: 60rem) 22vw, 45vw"/>
                    <span class="f-bloom__name">{{ $occasion->name }}</span>
                    <span class="f-bloom__line">{{ $occasion->line }}</span>
                </a>
            @endforeach
        </div>
    </section>

    <section class="f-section f-gifts" id="gifts">
        <header class="f-head" data-enter><p class="f-script">Most beloved</p><h2>Bestselling gift stories</h2><p class="f-sample">Sample products and prices for this preview</p></header>
        <div class="f-stories">
            @foreach ($content['products'] as $i => $product)
                <article class="f-card" data-enter data-card>
                    <div class="f-card__media">
                        <x-ui.picture :name="$product->image" :alt="$product->imageAlt" sizes="(min-width: 60rem) 30vw, 85vw"/>
                        <x-ui.wishlist-button class="f-card__wish" :slug="$product->slug" :name="$product->name"/>
                    </div>
                    <div class="f-card__page">
                        <p class="f-card__chapter">Chapter {{ ['one', 'two', 'three', 'four'][$i] }}@if ($product->badge) · {{ $product->badge }}@endif</p>
                        <h3>{{ $product->name }}</h3>
                        <p class="f-card__story">{{ $content['stories'][$product->slug] }}</p>
                        <p class="f-card__sum">{{ $product->summary }}</p>
                        <div class="f-card__foot">
                            <span class="f-card__price">{{ $product->price() }}</span>
                            @include('dev.concepts.shared.add', ['class' => 'f-btn f-btn--small'])
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="f-section f-build" id="build" x-data="picker" data-start="blush" x-bind:data-choice="choice" data-choice="blush">
        <div class="f-build__art" data-enter>
            <x-ui.picture name="f-build" alt="Two gift boxes with lilac and plum ribbons" sizes="(min-width: 60rem) 40vw, 90vw"/>
            <img src="{{ $art('stem') }}" alt="" width="360" height="900" loading="lazy">
        </div>
        <div class="f-build__text" data-enter>
            <p class="f-script">Build your own hamper</p>
            <h2>Gather a garden of your own</h2>
            <ol class="f-steps">
                @foreach ($content['hamper'] as $i => $step)
                    <li><span>{{ $i + 1 }}</span><div><strong>{{ $step['name'] }}</strong><p>{{ $step['note'] }}</p></div></li>
                @endforeach
            </ol>
            <div class="f-swatches needs-js" role="group" aria-label="Ribbon colour">
                <span>Ribbon</span>
                @foreach (['blush' => 'Blush', 'lilac' => 'Lilac', 'plum' => 'Plum'] as $key => $text)
                    <button class="f-swatch f-swatch--{{ $key }}" type="button" aria-label="{{ $text }}" x-on:click="only('{{ $key }}')" x-bind:aria-pressed="has('{{ $key }}')"></button>
                @endforeach
            </div>
            <button class="f-btn" type="button" x-data="soon" x-on:click="tell">Start creating</button>
        </div>
    </section>

    <section class="f-section f-personal" id="personal" x-data="monogram" data-fallback="Clara">
        <div class="f-personal__text" data-enter>
            <p class="f-script">Personalised gifts</p>
            <h2>Keepsakes that <em>know their name</em></h2>
            <p>Calligraphed tags, embroidered linen and pressed-flower cards, each made for one person only.</p>
            <div class="f-field needs-js"><label for="f-name">Who is it for?</label><input id="f-name" type="text" maxlength="16" autocomplete="off" placeholder="Clara" x-model="name"></div>
        </div>
        <div class="f-letter" data-enter>
            <x-ui.picture name="f-personal" alt="A handwritten letter beside a pen" sizes="(min-width: 60rem) 40vw, 90vw"/>
            <div class="f-letter__note"><p>Dearest <span x-text="shown" aria-live="polite">Clara</span>,</p><p class="f-letter__body">May this find you somewhere lovely.</p></div>
        </div>
    </section>

    <section class="f-story" id="story">
        <img class="f-story__garland" src="{{ $art('garland') }}" alt="" width="900" height="260" loading="lazy">
        <div class="f-story__inner">
            <div data-enter>
                <p class="f-script">Our story</p>
                <h2>It began with a single painted rose</h2>
            </div>
            <x-ui.picture name="f-story" alt="A loose bouquet of wildflowers in warm light" sizes="(min-width: 60rem) 30vw, 80vw" data-enter/>
            <div class="f-story__copy" data-enter>
                <p>Thulika means brush. Our first gift was a watercolour rose tucked into a box of tea, and the note that came back made us keep going.</p>
                <p>Today we still paint, pick and pack in small batches, so every box carries a little of the morning it was made.</p>
            </div>
        </div>
    </section>

    <section class="f-section f-corporate" id="corporate">
        <div class="f-corporate__inner" data-enter>
            <div class="f-corporate__text">
                <p class="f-script">Corporate gifting</p>
                <h2>Gratitude for the whole team</h2>
                <p>Thoughtful boxes for welcomes, milestones and festivals, each finished with a personal note.</p>
                <button class="f-btn f-btn--light" type="button" x-data="soon" x-on:click="tell">Plan with us</button>
            </div>
            <x-ui.picture name="f-corporate" alt="An abundance of pink roses" sizes="(min-width: 60rem) 40vw, 90vw"/>
        </div>
    </section>

    <section class="f-section f-quotes" aria-labelledby="f-quotes">
        <header class="f-head" data-enter><p class="f-script">Letters we kept</p><h2 id="f-quotes">Kind words</h2><p class="f-sample">Sample testimonials</p></header>
        <div class="f-notes">
            @foreach ($content['testimonials'] as $t)
                <figure data-enter><blockquote>{{ $t['quote'] }}</blockquote><figcaption><span>{{ $t['name'] }}</span>{{ $t['detail'] }}</figcaption></figure>
            @endforeach
        </div>
    </section>

    <section class="f-section f-gallery" aria-labelledby="f-gallery">
        <header class="f-head" data-enter><p class="f-script">Pressed between pages</p><h2 id="f-gallery">Scenes from the garden</h2></header>
        <div class="f-meadow">
            @foreach ($content['gallery'] as $g)<x-ui.picture :name="$g['image']" :alt="$g['alt']" sizes="(min-width: 60rem) 30vw, 45vw" data-enter/>@endforeach
        </div>
    </section>
</main>

<footer class="f-footer">
    <img class="f-footer__art" src="{{ $art('bouquet') }}" alt="" width="700" height="700" loading="lazy">
    <div class="f-footer__inner">
        <div class="f-footer__brand">
            <p class="f-script">Until the next bloom</p>
            <img src="{{ $concept->logo() }}" alt="Thulika Hampers" width="380" height="108" loading="lazy">
        </div>
        @foreach (['Wander' => ['gifts' => 'Gift stories', 'occasions' => 'Occasions', 'build' => 'Create a box'], 'Services' => ['personal' => 'Keepsakes', 'corporate' => 'Corporate gifting'], 'Thulika' => ['story' => 'Our garden', 'top' => 'Back to top']] as $title => $links)
            <div><h2>{{ $title }}</h2><ul>@foreach ($links as $id => $text)<li><a href="#{{ $id }}">{{ $text }}</a></li>@endforeach</ul></div>
        @endforeach
    </div>
    <p class="f-footer__legal">© {{ date('Y') }} Thulika Hampers · Design preview F with sample content and placeholder photography</p>
</footer>

<dialog class="menu-panel f-menu" id="menu" aria-label="Menu">
    <button class="icon-btn f-menu__close" type="button" data-close aria-label="Close menu"><x-ui.icon name="x"/></button>
    <p class="f-script">Where to?</p>
    <nav aria-label="Mobile">@foreach ($nav + ['corporate' => 'Corporate gifting'] as $id => $text)<a href="#{{ $id }}" data-close>{{ $text }}</a>@endforeach</nav>
</dialog>
</x-concept-page>
