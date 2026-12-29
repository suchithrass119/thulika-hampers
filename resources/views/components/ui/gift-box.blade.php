@props(['recipient' => 'For Meera'])

<div {{ $attributes->class('grid gap-6 justify-items-center') }} x-data="giftBox">
    <svg class="gift-box" viewBox="0 0 400 360" role="img" aria-label="A gift box with a handwritten note and flowers inside" x-ref="box">
        <ellipse class="gift-box__shadow" cx="200" cy="342" rx="158" ry="11"/>
        <path class="gift-box__inside" d="M62 172h276v40H62z"/>
        <g data-gift="flowers">
            @foreach ([[128, 176, 27], [272, 178, 26], [168, 158, 22], [236, 160, 21]] as [$x, $y, $r])
                <g transform="translate({{ $x }} {{ $y }})">
                    <path class="gift-box__leaf" d="M-{{ $r + 14 }} 6C-{{ $r }}-10-{{ $r - 8 }}-8-8 4-{{ $r - 8 }} 14-{{ $r }} 14-{{ $r + 14 }} 6z"/>
                    @foreach ([0, 72, 144, 216, 288] as $angle)
                        <ellipse class="gift-box__petal" cx="0" cy="-{{ round($r * .5) }}" rx="{{ round($r * .46) }}" ry="{{ round($r * .56) }}" transform="rotate({{ $angle }})"/>
                    @endforeach
                    <circle class="gift-box__petal--deep" r="{{ round($r * .36) }}"/>
                </g>
            @endforeach
        </g>
        <g data-gift="card">
            <path class="gift-box__card" d="M132 118h136v130H132z"/>
            <text class="gift-box__text" x="200" y="166" text-anchor="middle">{{ $recipient }}</text>
        </g>
        <path class="gift-box__paper" d="M62 204l26-20 26 20 24-22 28 22 34-24 32 24 28-22 24 22 26-20 28 20v14H62z"/>
        <path class="gift-box__base" d="M62 206h276v130H62z"/>
        <path class="gift-box__side" d="M62 206h276v12H62z"/>
        <path class="gift-box__band" d="M178 206h44v130h-44z"/>
        <path class="gift-box__band-shade" d="M178 206h44v12h-44z"/>
        <g data-gift="lid">
            <path class="gift-box__base" d="M50 160h300v48H50z"/>
            <path class="gift-box__side" d="M50 202h300v6H50z"/>
            <path class="gift-box__band" d="M178 160h44v48h-44z"/>
            <g data-gift="bow">
                <path class="gift-box__band-shade" d="M200 158c-20 4-46 20-62 42l20-2 8 14c10-24 24-42 38-52zM200 158c20 4 46 20 62 42l-20-2-8 14c-10-24-24-42-38-52z"/>
                <path class="gift-box__band" d="M200 158c-26-44-84-62-98-36-12 24 40 44 98 36zM200 158c26-44 84-62 98-36 12 24-40 44-98 36z"/>
                <path class="gift-box__band-shade" d="M196 154c-24-24-62-36-72-24-6 12 32 24 72 24zM204 154c24-24 62-36 72-24 6 12-32 24-72 24z"/>
                <path class="gift-box__band" d="M186 148q14-8 28 0 5 11 0 22-14 6-28 0-5-11 0-22z"/>
            </g>
        </g>
    </svg>
    <x-ui.button class="needs-js" variant="secondary" x-on:click="toggle" x-bind:aria-pressed="opened"><span x-text="label">Open the gift</span></x-ui.button>
</div>
