@props(['name', 'items'])

<div {{ $attributes->class('accordion') }}>
    @foreach ($items as $question => $answer)
        <details name="{{ $name }}" @if ($loop->first) open @endif>
            <summary>{{ $question }}<x-ui.icon name="plus"/></summary>
            <p class="max-w-prose pb-6 text-muted">{{ $answer }}</p>
        </details>
    @endforeach
</div>
