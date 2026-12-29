@php
    use App\Modules\DesignSystem\DesignTokens;
    use App\Modules\DesignSystem\Direction;
    use App\Modules\DesignSystem\Logo;

    $catalog = json_encode(array_map(fn ($product) => $product->forBrowser(), $products), JSON_THROW_ON_ERROR);
    $status = ['danger' => '#9B2323', 'success' => '#35603F'];
@endphp
<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $direction->letter() }}. {{ $direction->label() }} | Thulika design system</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset("brand/{$logo->value}-favicon.svg") }}">
    @vite(['resources/css/app.css', 'resources/css/showcase.css', 'resources/js/app.js'])
</head>
<body id="top" data-catalog="{{ $catalog }}">
<aside class="showcase-bar" aria-label="Design review">
    <p><strong>Design review.</strong> Sample products and prices.</p>
    <nav aria-label="Visual direction">
        @foreach (Direction::cases() as $option)
            <a href="{{ route('dev.design-system', ['direction' => $option->value]) }}" @if ($option === $direction) aria-current="page" @endif>{{ $option->letter() }}<span class="direction-name">.&nbsp;{{ $option->label() }}</span></a>
        @endforeach
    </nav>
</aside>

<div class="stage" data-direction="{{ $direction->value }}">
<main>
    @include("dev.heroes.{$direction->value}", ['level' => 'h1', 'id' => 'main', 'navLabel' => 'Main'])

    {{-- ---------------------------------------------------------------- Directions --}}
    <section class="showcase-section" id="directions">
        <header>
            <h2 class="showcase-title">Three directions</h2>
            <p>You are viewing {{ $direction->letter() }}, {{ $direction->label() }}. The same headline, set three ways. Choose one to see the whole page change.</p>
        </header>
        <div class="concepts">
            @foreach (Direction::cases() as $option)
                <div class="stage concept grid content-start gap-5" data-direction="{{ $option->value }}">
                    <p class="text-small text-muted">Direction {{ $option->letter() }}</p>
                    <h3 class="text-title">{{ $option->label() }}</h3>
                    <x-ui.divider class="ml-0" :direction="$option"/>
                    <p class="font-display text-lede">Thoughtful Gifts, Beautifully Wrapped.</p>
                    <p>{{ $option->idea() }}</p>
                    <p class="text-small text-muted">{{ $option->typefaces() }}</p>
                    <div class="mt-auto pt-3">
                        <x-ui.button :href="route('dev.design-system', ['direction' => $option->value])" :variant="$option === $direction ? 'primary' : 'secondary'">{{ $option === $direction ? 'Viewing now' : 'View direction '.$option->letter() }}</x-ui.button>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ---------------------------------------------------------------- Logos --}}
    <section class="showcase-section" id="logos">
        <header>
            <h2 class="showcase-title">Logo concepts</h2>
            <p>Three provisional ideas. Any of them works with any direction: choose one to see it in the header, footer and browser tab.</p>
        </header>
        <div class="concepts">
            @foreach (Logo::cases() as $option)
                <article class="grid content-start gap-4">
                    <h3 class="text-heading">{{ $option->label() }}</h3>
                    <p class="text-small text-muted">{{ $option->idea() }}</p>
                    <div class="logo-panel logo-panel--light"><x-ui.logo class="h-28 w-auto" :concept="$option" alt="{{ $option->label() }} wordmark on a light background"/></div>
                    <div class="logo-panel logo-panel--dark"><x-ui.logo class="h-28 w-auto" :concept="$option" tone="dark" alt="{{ $option->label() }} wordmark on a dark background"/></div>
                    <div class="grid grid-cols-2 gap-4">
                        @foreach (['light', 'dark'] as $tone)
                            <div class="logo-panel logo-panel--{{ $tone }}">
                                <x-ui.logo class="size-20" :concept="$option" part="monogram" :tone="$tone" alt="Monogram, {{ $tone }} version"/>
                                <div class="logo-row">
                                    <x-ui.logo class="size-12" :concept="$option" part="icon" :tone="$tone" alt="Compact icon, {{ $tone }} version"/>
                                    <img class="size-8" src="{{ asset("brand/{$option->value}-favicon.svg") }}" width="32" height="32" alt="Favicon at 32 pixels">
                                    <img class="size-4" src="{{ asset("brand/{$option->value}-favicon.svg") }}" width="16" height="16" alt="Favicon at 16 pixels">
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="logo-panel logo-panel--light"><x-ui.logo class="h-20 w-auto" :concept="$option" tone="mono" alt="{{ $option->label() }} in one colour"/></div>
                    <a class="text-link justify-self-start" href="{{ route('dev.design-system', ['direction' => $direction->value, 'logo' => $option->value]) }}" @if ($option === $logo) aria-current="true" @endif>{{ $option === $logo ? 'Shown in the header now' : 'Try the '.$option->label().' logo here' }}</a>
                </article>
            @endforeach
        </div>
    </section>

    {{-- ---------------------------------------------------------------- Tokens --}}
    <section class="showcase-section" id="tokens">
        <header>
            <h2 class="showcase-title">Colour and type</h2>
            <p>Every value comes from one theme file. Contrast is measured against the page colour; text needs at least 4.5.</p>
        </header>
        <div class="showcase-group">
            <h3>Palette</h3>
            <ul class="swatches">
                @foreach ([
                    'page' => 'bg-page', 'surface' => 'bg-surface', 'tint' => 'bg-tint', 'ink' => 'bg-ink', 'muted' => 'bg-muted',
                    'action' => 'bg-action', 'action-hover' => 'bg-action-hover', 'accent' => 'bg-accent', 'ornament' => 'bg-ornament',
                    'line' => 'bg-line', 'control' => 'bg-control', 'deep' => 'bg-deep', 'danger' => 'bg-danger', 'success' => 'bg-success',
                ] as $token => $class)
                    @php($hex = $colours[$token] ?? $status[$token])
                    <li>
                        <span class="swatch {{ $class }}"></span>
                        <span class="font-semibold">{{ str($token)->replace('-', ' ')->ucfirst() }}</span>
                        <span class="text-muted tabular-nums">{{ $hex }}, {{ number_format(DesignTokens::contrast($hex, $colours['page']), 1) }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="showcase-group">
            <h3>Typography</h3>
            <div>
                <div class="type-row"><span>Display</span><p class="hero__title">Beautifully Wrapped</p></div>
                <div class="type-row"><span>Title</span><p class="font-display text-title">For the people who stay</p></div>
                <div class="type-row"><span>Heading</span><p class="font-display text-heading">Chosen slowly, wrapped by hand</p></div>
                <div class="type-row"><span>Product name</span><p class="font-product text-heading">The Midnight Keepsake</p></div>
                <div class="type-row"><span>Lead text</span><p class="max-w-prose text-lede">Tell us who it is for and what they love. We will do the rest, down to the last fold of paper.</p></div>
                <div class="type-row"><span>Body</span><p class="max-w-prose">Every hamper is packed to order. Your message is written on a card and tied into the ribbon, so it is the first thing they read.</p></div>
                <div class="type-row"><span>Small and label</span><p><span class="text-small">Delivered in two to four days</span><br><span class="text-label text-muted">Prices include all taxes</span></p></div>
                @if ($direction === Direction::Romantic)
                    <div class="type-row"><span>Accent, used once per view</span><p class="script">with all my love</p></div>
                @endif
            </div>
        </div>
        <div class="showcase-group">
            <h3>Space, shape and depth</h3>
            <div class="state-grid">
                <figure><div class="token-bar w-4"></div><div class="token-bar w-8"></div><div class="token-bar w-16"></div><div class="token-bar w-32"></div><figcaption>Spacing in steps of 4px: 16, 32, 64, 128</figcaption></figure>
                <figure><div class="h-20 w-full rounded-card border border-line bg-surface"></div><figcaption>Card corner and hairline border</figcaption></figure>
                <figure><div class="h-20 w-full rounded-control border border-control bg-surface"></div><figcaption>Control corner and field border</figcaption></figure>
                <figure><div class="h-20 w-full rounded-card bg-surface shadow-raised"></div><figcaption>Raised shadow</figcaption></figure>
                <figure><div class="h-20 w-full rounded-card bg-surface shadow-panel"></div><figcaption>Panel shadow</figcaption></figure>
            </div>
        </div>
    </section>

    {{-- ---------------------------------------------------------------- Controls --}}
    <section class="showcase-section" id="controls">
        <header>
            <h2 class="showcase-title">Buttons and fields</h2>
            <p>Each state is shown side by side. The first in every row is live.</p>
        </header>
        @foreach (['primary' => 'Primary button', 'secondary' => 'Secondary button'] as $variant => $heading)
            <div class="showcase-group">
                <h3>{{ $heading }}</h3>
                <div class="state-grid">
                    <figure><x-ui.button :variant="$variant">Send a gift</x-ui.button><figcaption>Default</figcaption></figure>
                    <figure><x-ui.button :variant="$variant" data-state="hover">Send a gift</x-ui.button><figcaption>Hover</figcaption></figure>
                    <figure><x-ui.button :variant="$variant" data-state="focus">Send a gift</x-ui.button><figcaption>Focus</figcaption></figure>
                    <figure><x-ui.button :variant="$variant" data-state="active">Send a gift</x-ui.button><figcaption>Pressed</figcaption></figure>
                    <figure><x-ui.button :variant="$variant" disabled>Send a gift</x-ui.button><figcaption>Disabled</figcaption></figure>
                    <figure><x-ui.button :variant="$variant" loading>Sending</x-ui.button><figcaption>Loading</figcaption></figure>
                </div>
            </div>
        @endforeach
        <div class="showcase-group">
            <h3>Links and small controls</h3>
            <div class="state-grid">
                <figure><a class="text-link" href="#controls">Read our story<x-ui.icon name="arrow-right"/></a><figcaption>Text link</figcaption></figure>
                <figure><a class="text-link" href="#controls" data-state="hover">Read our story<x-ui.icon name="arrow-right"/></a><figcaption>Text link, hover</figcaption></figure>
                <figure><a class="text-link" href="#controls" data-state="focus">Read our story<x-ui.icon name="arrow-right"/></a><figcaption>Text link, focus</figcaption></figure>
                <figure><x-ui.quantity label="Quantity, sample" value="1"/><figcaption>Quantity, at its minimum</figcaption></figure>
                <figure><x-ui.quantity label="Quantity, sample two" value="3"/><figcaption>Quantity</figcaption></figure>
                <figure><x-ui.wishlist-button class="text-action" slug="sample" name="this gift"/><figcaption>Wishlist, press to save</figcaption></figure>
            </div>
        </div>
        <div class="showcase-group">
            <h3>Fields</h3>
            <div class="grid gap-x-10 gap-y-8 @3xl:grid-cols-2">
                <x-ui.field id="recipient" label="Who is it for?" placeholder="Their first name" help="We write this on the card." autocomplete="off" maxlength="60"/>
                <x-ui.field id="occasion" label="Occasion" type="select" :options="['' => 'Choose an occasion', 'birthday' => 'Birthday', 'wedding' => 'Wedding', 'thanks' => 'Thank you']"/>
                <x-ui.field id="email" label="Email, in focus" type="email" placeholder="you@example.com" data-state="focus" autocomplete="off"/>
                <x-ui.field id="pincode" label="PIN code, with an error" value="6950" inputmode="numeric" error="Enter all 6 digits of the PIN code." maxlength="6"/>
                <x-ui.field id="coupon" label="Gift code, disabled" value="Sign in to use a code" disabled/>
                <div class="field"><span class="field__label" aria-hidden="true">Search</span><x-ui.search-bar id="sample-search" label="Sample" x-on:submit.prevent=""/></div>
                <x-ui.field id="note" label="Your message" type="textarea" placeholder="Write as if you were there" maxlength="240"/>
                <div class="self-end" x-data="submitDemo">
                    <button class="btn btn--primary" type="button" x-on:click="run" x-bind:aria-busy="busy" x-bind:aria-disabled="busy"><span class="spinner" aria-hidden="true" x-cloak x-show="busy"></span><span x-text="label">Save the note</span></button>
                </div>
            </div>
        </div>
    </section>

    {{-- ---------------------------------------------------------------- Products --}}
    <section class="showcase-section" id="gifts">
        <header>
            <h2 class="showcase-title">Gifts, chosen slowly</h2>
            <p>Product cards. Hover or tab into one to see its second photograph. All products and prices are samples.</p>
        </header>
        <div class="card-grid" data-rise>
            @foreach ($products as $product)
                <x-ui.product-card :product="$product"/>
            @endforeach
        </div>
        <div class="showcase-group mt-16">
            <h3>Prices and badges</h3>
            <div class="state-grid">
                <figure><x-ui.price price="₹3,450"/><figcaption>Price</figcaption></figure>
                <figure><x-ui.price price="₹2,850" previous="₹3,250"/><figcaption>Reduced price</figcaption></figure>
                <figure><x-ui.price price="₹1,240" from/><figcaption>Starting price</figcaption></figure>
                <figure><x-ui.badge>New</x-ui.badge><figcaption>Badge</figcaption></figure>
                <figure><x-ui.badge tone="strong">Save ₹400</x-ui.badge><figcaption>Promotion</figcaption></figure>
                <figure><x-ui.badge tone="quiet">Made to order</x-ui.badge><figcaption>Quiet</figcaption></figure>
            </div>
        </div>
    </section>

    <section class="showcase-section" id="occasions">
        <header>
            <h2 class="showcase-title">What are we celebrating?</h2>
            <p>Occasion cards.</p>
        </header>
        <div class="card-grid card-grid--occasions" data-rise>
            @foreach ($occasions as $occasion)
                <x-ui.occasion-card :occasion="$occasion"/>
            @endforeach
        </div>
    </section>

    {{-- ---------------------------------------------------------------- Overlays and states --}}
    <section class="showcase-section" id="states">
        <header>
            <h2 class="showcase-title">Panels, messages and waiting</h2>
            <p>Escape closes any panel, and focus returns to the button that opened it.</p>
        </header>
        <div class="needs-js flex flex-wrap gap-4">
            <x-ui.button variant="secondary" data-open="bag" aria-haspopup="dialog" icon="shopping-bag">Bag</x-ui.button>
            <x-ui.button variant="secondary" data-open="mobile-nav" aria-haspopup="dialog" icon="menu">Mobile menu</x-ui.button>
            <x-ui.button variant="secondary" data-open="sample-modal" aria-haspopup="dialog">Dialog</x-ui.button>
            <x-ui.button variant="secondary" x-data="toaster" x-on:click="show" data-text="Rose Reverie saved to your wishlist" data-tone="plain">Message</x-ui.button>
            <x-ui.button variant="secondary" x-data="toaster" x-on:click="show" data-text="We could not save that. Please try again." data-tone="error">Error message</x-ui.button>
        </div>
        <div class="mt-14 grid gap-x-8 gap-y-12 @3xl:grid-cols-3">
            <x-ui.skeleton-card class="content-start"/>
            <x-ui.empty-state class="content-center border border-line" title="No gifts match that" text="Try another occasion, or widen the price range."><x-ui.button variant="secondary">Clear filters</x-ui.button></x-ui.empty-state>
            <x-ui.error-state class="content-center border border-line" title="The gifts did not load" text="Your connection may have dropped. Nothing in your bag is lost."><x-ui.button variant="secondary" icon="rotate-ccw">Try again</x-ui.button></x-ui.error-state>
        </div>
        <x-ui.accordion class="mt-14 max-w-3xl" name="sample-faq" :items="[
            'Can I add my own message?' => 'Yes. We write it by hand on a card and tie it into the ribbon.',
            'How soon will it arrive?' => 'This is sample text. Real delivery times will be written by the shop owner.',
            'Can I send it straight to someone else?' => 'Yes. Prices are left out of the parcel, so only your note is inside.',
        ]"/>
    </section>

    {{-- ---------------------------------------------------------------- Motion --}}
    <section class="showcase-section" id="build">
        <header>
            <h2 class="showcase-title">Signature motion</h2>
            <p class="motion-reduce:hidden">Movement copies the hand: a ribbon pulled, a lid lifted, a page uncovered.</p>
            <p class="hidden motion-reduce:block">Your device asks for less motion, so these change without moving.</p>
        </header>
        <div class="grid items-start gap-x-14 gap-y-16 @3xl:grid-cols-2">
            <div class="showcase-group">
                <h3>Opening the gift</h3>
                <div class="pt-20"><x-ui.gift-box/></div>
            </div>
            <div class="showcase-group mt-0!">
                <h3>A photograph, uncovered</h3>
                <x-ui.picture class="aspect-5/4 rounded-card" id="reveal-demo" name="story-atelier" alt="Hands folding wrapping paper around a gift" sizes="(min-width: 64rem) 42vw, 90vw" data-reveal/>
                <x-ui.button class="needs-js justify-self-start motion-reduce:hidden" variant="secondary" data-replay="reveal-demo" data-effect="reveal" icon="rotate-ccw">Play again</x-ui.button>
            </div>
        </div>
        <div class="showcase-group mt-16">
            <h3>The flowing ribbon</h3>
            <div class="ornament-box"><x-ui.ribbon class="ribbon--soft" id="ribbon-demo-mask"/></div>
            <div id="ribbon-demo" class="ornament-box"><x-ui.ribbon id="ribbon-demo-deep"/></div>
            <x-ui.button class="needs-js justify-self-start motion-reduce:hidden" variant="secondary" data-replay="ribbon-demo" data-effect="ribbon" icon="rotate-ccw">Play again</x-ui.button>
        </div>
        <div class="grid items-center gap-10 pt-16 @3xl:grid-cols-2">
            <div class="showcase-group">
                <h3>Brand divider</h3>
                <x-ui.divider :direction="$direction"/>
            </div>
            <div class="showcase-group mt-0!">
                <h3>Handwritten note</h3>
                <div class="gift-note justify-self-start"><p class="script">Dear Amma, for every early morning.</p></div>
            </div>
        </div>
    </section>

    {{-- ---------------------------------------------------------------- Mobile --}}
    <section class="showcase-section" id="mobile">
        <header>
            <h2 class="showcase-title">In the hand</h2>
            <p>These are the live components at 370 pixels wide, not pictures. Scroll inside each one.</p>
        </header>
        <div class="phones" role="group" aria-label="Phone previews" tabindex="0">
            <div class="phone"><div class="stage" data-direction="{{ $direction->value }}" tabindex="0" role="group" aria-label="Home page on a phone">
                @include("dev.heroes.{$direction->value}", ['level' => 'h3', 'id' => 'phone', 'navLabel' => 'Phone preview'])
            </div></div>
            <div class="phone"><div class="stage" data-direction="{{ $direction->value }}" tabindex="0" role="group" aria-label="Gift list on a phone">
                <x-ui.site-header :logo="$logo" nav-label="Phone preview, gifts"/>
                <div class="wrap grid gap-8 py-6">
                    <h3 class="text-title">Gifts under ₹3,500</h3>
                    <x-ui.product-card :product="$products[1]" level="h4"/>
                    <x-ui.product-card :product="$products[0]" level="h4"/>
                </div>
            </div></div>
            <div class="phone"><div class="stage" data-direction="{{ $direction->value }}" tabindex="0" role="group" aria-label="Occasions and footer on a phone">
                <div class="wrap grid gap-8 py-10">
                    <h3 class="text-title">What are we celebrating?</h3>
                    <x-ui.search-bar id="phone-search" label="Phone preview" x-on:submit.prevent=""/>
                    <div class="card-grid card-grid--occasions">
                        @foreach ($occasions as $occasion)
                            <x-ui.occasion-card :occasion="$occasion"/>
                        @endforeach
                    </div>
                </div>
                <x-ui.site-footer :logo="$logo" :direction="$direction" level="h4"/>
            </div></div>
        </div>
    </section>
</main>

<x-ui.site-footer :logo="$logo" :direction="$direction"/>

<x-ui.bag-drawer/>
<x-ui.mobile-nav :logo="$logo"/>
<x-ui.modal id="search" title="Search"><x-ui.search-bar id="header-search" label="Header" x-on:submit.prevent=""/><p class="text-small text-muted">Search is connected in a later milestone.</p></x-ui.modal>
<x-ui.modal id="sample-modal" title="Add a handwritten note?">
    <p>We write your words on a card and tie it into the ribbon. It costs nothing extra.</p>
    <div class="flex flex-wrap gap-3 pt-2"><x-ui.button data-close>Add a note</x-ui.button><x-ui.button variant="secondary" data-close>No, thank you</x-ui.button></div>
</x-ui.modal>
<x-ui.toasts/>
</div>
</body>
</html>
