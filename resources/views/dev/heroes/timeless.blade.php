<section class="hero hero-timeless on-deep">
    <x-ui.picture class="hero__photo" name="hero" alt="Gift box with a satin bow on a deep burgundy cloth" sizes="100vw" eager/>
    <x-ui.site-header :logo="$logo" tone="light" :nav-label="$navLabel"/>
    <div class="hero__text">
        <{{ $level }} class="hero__title">Thoughtful Gifts, <em class="block">Beautifully Wrapped.</em></{{ $level }}>
        <p class="hero__lede">Hampers composed like a letter: one careful choice after another, then sealed by hand.</p>
        <div class="hero__actions">
            <x-ui.button variant="light" href="#gifts">Explore the gifts</x-ui.button>
            <a class="text-link" href="#build">Build your own<x-ui.icon name="arrow-right"/></a>
        </div>
    </div>
</section>
