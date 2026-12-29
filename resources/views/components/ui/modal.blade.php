@props(['id', 'title'])

<dialog {{ $attributes->class('modal') }} id="{{ $id }}" aria-labelledby="{{ $id }}-title">
    <div class="grid gap-5 p-7 pt-5">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-heading" id="{{ $id }}-title">{{ $title }}</h2>
            <button class="icon-btn -mr-2.5" type="button" data-close aria-label="Close"><x-ui.icon name="x"/></button>
        </div>
        {{ $slot }}
    </div>
</dialog>
