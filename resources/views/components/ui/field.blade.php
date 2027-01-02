@props(['id', 'label', 'type' => 'text', 'help' => null, 'error' => null, 'options' => null, 'name' => null])

@php($described = trim(($help ? "{$id}-help " : '').($error ? "{$id}-error" : '')))
@php($control = $attributes->class('control')->merge(['id' => $id, 'name' => $name ?? $id, 'aria-describedby' => $described ?: null, 'aria-invalid' => $error ? 'true' : null]))

<div class="field">
    <label class="field__label" for="{{ $id }}">{{ $label }}</label>
    @if ($type === 'select')
        <div class="select">
            <select {{ $control }}>
                @foreach ($options as $value => $text)
                    <option value="{{ $value }}">{{ $text }}</option>
                @endforeach
            </select>
            <x-ui.icon name="chevron-down"/>
        </div>
    @elseif ($type === 'textarea')
        <textarea {{ $control }}>{{ $slot }}</textarea>
    @else
        <input {{ $control }} type="{{ $type }}">
    @endif
    @if ($help)
        <p class="field__help" id="{{ $id }}-help">{{ $help }}</p>
    @endif
    @if ($error)
        <p class="field__error" id="{{ $id }}-error"><x-ui.icon name="circle-alert" size="16"/>{{ $error }}</p>
    @endif
</div>
