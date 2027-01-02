@props(['logo'])

<dialog class="drawer drawer--left" id="mobile-nav" aria-label="Menu">
    <div class="drawer__head">
        <x-ui.logo class="h-11 w-auto" :concept="$logo"/>
        <button class="icon-btn -mr-2.5" type="button" data-close aria-label="Close menu"><x-ui.icon name="x"/></button>
    </div>
    <div class="drawer__body grid content-start gap-6 py-6">
        <x-ui.search-bar id="mobile-search" label="Menu"/>
        <nav class="mobile-nav__links" aria-label="Mobile">
            @foreach ([
                'occasions' => 'Occasions',
                'gifts' => 'Gifts',
                'build' => 'Build a hamper',
                'birthday' => 'Birthday hampers',
                'anniversary' => 'Anniversary hampers',
                'wedding' => 'Wedding hampers',
                'baby' => 'Baby hampers',
                'festival' => 'Festive collections',
                'enquiry' => 'Custom hamper enquiry',
                'corporate' => 'Corporate',
                'story' => 'Our story',
            ] as $target => $text)
                <a href="#{{ $target }}" data-close>{{ $text }}<x-ui.icon name="arrow-right"/></a>
            @endforeach
        </nav>
        <a class="inline-flex min-h-11 items-center gap-3" href="#account" data-close><x-ui.icon name="user"/>Account pages open later</a>
    </div>
</dialog>
