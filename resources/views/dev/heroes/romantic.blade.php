<section class="hero hero-romantic">
    <x-ui.site-header :logo="$logo" :nav-label="$navLabel"/>
    <x-ui.ribbon :id="$id.'-ribbon'"/>
    <div class="hero__layout">
        <div class="hero__text">
            <p class="script">for someone you love</p>
            <{{ $level }} class="hero__title">Thoughtful Gifts, Beautifully Wrapped.</{{ $level }}>
            <x-ui.divider :direction="$direction"/>
            <p class="hero__lede">Fresh flowers, small treasures and a note in your own words, tied with satin.</p>
            <div class="hero__actions">
                <x-ui.button href="#gifts">Find a gift</x-ui.button>
                <a class="text-link" href="#build">Build your own<x-ui.icon name="arrow-right"/></a>
            </div>
        </div>
        <x-ui.picture class="hero__photo" name="romantic-scene" alt="Peonies and roses behind two gift boxes tied with burgundy ribbon and twine" sizes="(min-width: 56rem) 55vw, 100vw" eager/>
    </div>
</section>
