@props(['title', 'text'])

<x-ui.empty-state :title="$title" :text="$text">
    {{ $slot }}
</x-ui.empty-state>
