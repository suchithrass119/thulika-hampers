@props(['id'])

<svg {{ $attributes->class('ribbon') }} viewBox="0 0 1600 320" aria-hidden="true" data-ribbon><x-ui.ribbon-paths :mask="$id"/></svg>
