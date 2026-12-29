@props(['direction'])

@switch($direction->value)
    @case('timeless')
        {{-- A fine rule with a lozenge at its centre --}}
        <svg {{ $attributes->class('divider') }} viewBox="0 0 320 24" fill="none" stroke="currentColor" aria-hidden="true">
            <path d="M0 12h138M182 12h138"/><path d="m160 3 9 9-9 9-9-9z"/><path fill="currentColor" stroke="none" d="m160 8.5 3.5 3.5-3.5 3.5-3.5-3.5z"/><circle cx="144" cy="12" r="1.5" fill="currentColor" stroke="none"/><circle cx="176" cy="12" r="1.5" fill="currentColor" stroke="none"/>
        </svg>
        @break
    @case('romantic')
        {{-- A pen flourish around a small heart --}}
        <svg {{ $attributes->class('divider divider--rose') }} viewBox="0 0 320 40" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" aria-hidden="true">
            <path d="M146 21c-18-15-40-14-46-4-4 8 7 13 12 7 4-6-4-10-9-8M100 17C78 32 44 28 6 21"/><path d="M174 21c18-15 40-14 46-4 4 8-7 13-12 7-4-6 4-10 9-8M220 17c22 15 56 11 94 4"/><path class="divider__heart" stroke="none" d="M160 30c-7-5-10.5-8.6-10.5-12.7 0-3 2.2-5.2 5-5.2 2.3 0 4.3 1.3 5.5 3.4 1.2-2.1 3.2-3.4 5.5-3.4 2.8 0 5 2.2 5 5.2 0 4.1-3.5 7.7-10.5 12.7z"/>
        </svg>
        @break
    @default
        {{-- One pull of a loaded brush, drying towards the end --}}
        <svg {{ $attributes->class('divider') }} viewBox="0 0 320 28" fill="currentColor" aria-hidden="true">
            <path d="M4 15C28 7 70 5 118 7c60 2 112 6 160 2 14-1 28-3 38-2-9 4-22 6-35 8 10 0 18 0 25 1-34 6-74 5-112 4-52-1-96-4-138 0-20 2-38 5-50 3-5-2-6-5-2-8z"/><path d="M196 23c30 1 62 0 92-3-26 6-60 7-92 3zM40 25c22-3 44-3 66-2-22 3-44 5-66 2z"/>
        </svg>
@endswitch
