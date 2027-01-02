@props(['title', 'text'])

<section {{ $attributes->class('c-band c-band--deep on-deep') }}>
    <div class="c-section wrap c-copy c-center">
        <h2>{{ $title }}</h2>
        <p>{{ $text }}</p>
        {{ $slot }}
    </div>
</section>
