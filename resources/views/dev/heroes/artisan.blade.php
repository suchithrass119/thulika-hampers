<section class="hero hero-artisan">
    <x-ui.site-header :logo="$logo" :nav-label="$navLabel"/>
    <div class="hero__layout">
        <div class="hero__sheet" aria-hidden="true"></div>
        <x-ui.picture class="hero__photo" name="gallery-garden" alt="Kraft gift box on a table among fresh garden flowers" sizes="(min-width: 56rem) 42vw, 75vw" eager/>
        <div class="hero__text">
            <{{ $level }} class="hero__title">Thoughtful Gifts, <span class="brush-word">Beautifully<x-ui.brush/></span> Wrapped.</{{ $level }}>
            <p class="hero__lede">Made in small numbers by people who sign their work. Packed on our table, with your note on top.</p>
            <div class="hero__actions">
                <x-ui.button href="#gifts">See what’s on the table</x-ui.button>
                <a class="text-link" href="#build">Build your own<x-ui.icon name="arrow-right"/></a>
            </div>
        </div>
        <x-ui.picture class="hero__small" name="story-pen" alt="Fountain pen writing on paper" sizes="(min-width: 56rem) 24vw, 45vw" eager/>
        <p class="hero__caption">Every hamper leaves with a note, written by hand in ink.</p>
    </div>
</section>
