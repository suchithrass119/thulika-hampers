@props(['logo', 'tone' => 'dark', 'navLabel' => 'Main'])

<header {{ $attributes->class('site-header') }} @if ($tone === 'light') data-tone="light" @endif>
    <div class="site-header__bar">
        <button class="icon-btn site-header__menu needs-js" type="button" data-open="mobile-nav" aria-haspopup="dialog" aria-label="Open menu"><x-ui.icon name="menu" size="24"/></button>
        <a class="site-header__logo" href="#top"><x-ui.logo :concept="$logo" :tone="$tone === 'light' ? 'dark' : 'light'" alt="Thulika Hampers, home"/></a>
        <nav class="site-header__nav" aria-label="{{ $navLabel }}">
            <a class="nav-link" href="#occasions" aria-current="page">Occasions</a>
            <a class="nav-link" href="#gifts">Gifts</a>
            <a class="nav-link" href="#build">Build a hamper</a>
            <a class="nav-link" href="#corporate">Corporate</a>
        </nav>
        <div class="site-header__tools">
            <button class="icon-btn site-header__wide needs-js" type="button" data-open="search" aria-haspopup="dialog" aria-label="Search"><x-ui.icon name="search"/></button>
            <a class="icon-btn site-header__wide" href="#account" aria-label="Your account"><x-ui.icon name="user"/></a>
            <button class="icon-btn needs-js" type="button" data-open="bag" aria-haspopup="dialog" x-data x-bind:aria-label="$store.bag.label" aria-label="Open bag">
                <x-ui.icon name="shopping-bag"/>
                <span class="icon-btn__count" aria-hidden="true" x-cloak x-show="$store.bag.hasLines" x-text="$store.bag.count"></span>
            </button>
        </div>
    </div>
</header>
