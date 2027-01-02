@props(['tone' => 'ok'])
<div {{ $attributes->class(['admin-alert', 'admin-alert--'.$tone]) }} @if ($tone === 'error') role="alert" @else role="status" @endif>
    {{ $slot }}
</div>
