@props(['occasion'])

<a {{ $attributes->class('occasion-card') }} href="#{{ $occasion->slug }}">
    <span class="occasion-card__frame">
        <x-ui.picture :name="$occasion->image" :alt="$occasion->imageAlt" sizes="(min-width: 56rem) 22vw, 45vw"/>
    </span>
    <span class="occasion-card__text">
        <span class="occasion-card__name">{{ $occasion->name }}</span>
        <span class="occasion-card__line">{{ $occasion->line }}</span>
    </span>
</a>
