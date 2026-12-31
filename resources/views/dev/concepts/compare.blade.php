<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Compare six designs | Thulika Hampers</title>
    @vite(['resources/css/concepts/compare.css'])
</head>
<body>
<header class="k-top">
    <h1>Six designs for Thulika Hampers</h1>
    <p>Open any design as a full homepage. No design has been chosen. All products, prices and testimonials are samples.</p>
    <nav aria-label="Comparison sections"><a href="#designs">Designs</a><a href="#heroes">Heroes</a><a href="#cards">Product cards</a><a href="#logos">Logos</a><a href="#mobile">Mobile</a></nav>
</header>
<main>
    <section id="designs">
        <h2>Designs</h2>
        <div class="k-grid">
            @foreach ($concepts as $concept)
                <article class="k-item" data-concept="{{ $concept->value }}">
                    <a href="{{ route('dev.preview', $concept->value) }}" tabindex="-1" aria-hidden="true"><img src="{{ asset("images/compare/{$concept->value}-hero.jpg") }}" alt="" width="960" height="640"></a>
                    <div class="k-body">
                        <h3><span>{{ $concept->letter() }}</span> {{ $concept->label() }}</h3>
                        <p>{{ $concept->idea() }}</p>
                        <p class="k-meta">{{ $concept->typefaces() }}</p>
                        <ul class="k-swatches" aria-label="Palette">@foreach ($concept->palette() as $hex)<li><i></i>{{ $hex }}</li>@endforeach</ul>
                        <div class="k-links">
                            <a class="k-btn" href="{{ route('dev.preview', $concept->value) }}">Open {{ $concept->letter() }}</a>
                            <a href="{{ route('dev.preview', ['concept' => $concept->value, 'view' => 'clean']) }}">Without controls<span class="k-sr"> ({{ $concept->letter() }})</span></a>
                            @if ($concept->direction())<a href="{{ route('dev.design-system', ['direction' => $concept->value]) }}">Original showcase<span class="k-sr"> ({{ $concept->letter() }})</span></a>@endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
    @foreach (['heroes' => ['Hero comparison', 'hero', 960, 640], 'cards' => ['Product card comparison', 'card', 480, 640], 'mobile' => ['Mobile comparison', 'mobile', 390, 844]] as $id => [$title, $kind, $w, $h])
        @if ($id === 'mobile')
            <section id="logos">
                <h2>Logo comparison</h2>
                <div class="k-grid">
                    @foreach ($concepts as $concept)
                        <figure class="k-item k-logo" data-concept="{{ $concept->value }}">
                            <div class="k-logo__light"><img src="{{ $concept->logo() }}" alt="{{ $concept->logoName() }} logo" width="300" height="100" loading="lazy"></div>
                            <div class="k-logo__dark"><img src="{{ $concept->logo('wordmark', 'dark') }}" alt="{{ $concept->logoName() }} logo on dark" width="300" height="100" loading="lazy"><img src="{{ $concept->logo('monogram', 'dark') }}" alt="Monogram" width="64" height="64" loading="lazy"></div>
                            <figcaption><strong>{{ $concept->letter() }}</strong> {{ $concept->logoName() }}</figcaption>
                        </figure>
                    @endforeach
                </div>
            </section>
        @endif
        <section id="{{ $id }}">
            <h2>{{ $title }}</h2>
            <div class="k-grid k-grid--{{ $kind }}">
                @foreach ($concepts as $concept)
                    <figure class="k-item">
                        <a href="{{ route('dev.preview', $concept->value) }}"><img src="{{ asset("images/compare/{$concept->value}-{$kind}.jpg") }}" alt="{{ $title }}: design {{ $concept->letter() }}" width="{{ $w }}" height="{{ $h }}" loading="lazy"></a>
                        <figcaption><strong>{{ $concept->letter() }}</strong> {{ $concept->label() }}</figcaption>
                    </figure>
                @endforeach
            </div>
        </section>
    @endforeach
</main>
</body>
</html>
