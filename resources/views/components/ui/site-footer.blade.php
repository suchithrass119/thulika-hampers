@props(['logo', 'direction', 'level' => 'h2'])

<footer {{ $attributes->class('site-footer on-deep') }}>
    <div class="wrap grid gap-14">
        <div class="site-footer__grid">
            <div class="site-footer__brand grid content-start gap-5">
                <x-ui.logo :concept="$logo" tone="dark"/>
                <p class="max-w-xs text-small">Gifts chosen with care, wrapped by hand and sent with your words inside.</p>
            </div>
            @foreach ([
                'Gifts' => ['Birthdays', 'Weddings', 'Anniversaries', 'Festivals'],
                'Help' => ['Delivery', 'Returns', 'Track an order', 'Contact us'],
                'Thulika' => ['Our story', 'Corporate gifting', 'Journal', 'Privacy'],
            ] as $heading => $links)
                <div>
                    <{{ $level }} class="mb-3 text-lede">{{ $heading }}</{{ $level }}>
                    <ul class="text-small">
                        @foreach ($links as $link)
                            <li><a href="#top">{{ $link }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
        <x-ui.divider :direction="$direction"/>
        <p class="text-center text-label">© {{ date('Y') }} Thulika Hampers</p>
    </div>
</footer>
