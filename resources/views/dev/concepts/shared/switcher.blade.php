@unless ($clean)
    <nav class="switcher" aria-label="Design switcher">
        <details>
            <summary><b>{{ $concept->letter() }}</b> Switch design</summary>
            <div class="switcher__body">
                @foreach (\App\Modules\DesignSystem\Concept::cases() as $option)
                    <a href="{{ route('dev.preview', $option->value) }}" @if ($option === $concept) aria-current="page" @endif><b>{{ $option->letter() }}</b>{{ $option->label() }}</a>
                @endforeach
                <div class="switcher__foot">
                    <a href="{{ route('dev.compare') }}">Compare all</a>
                    <a href="{{ route('dev.preview', ['concept' => $concept->value, 'view' => 'clean']) }}">Hide this</a>
                </div>
            </div>
        </details>
    </nav>
@endunless
