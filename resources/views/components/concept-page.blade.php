@props(['concept', 'content', 'clean' => false])

<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $concept->letter() }}. {{ $concept->label() }} | Thulika Hampers preview</title>
    <link rel="icon" type="image/svg+xml" href="{{ $concept->logo('favicon') }}">
    @vite(array_filter([$concept->stylesheet(), $concept->direction() ? 'resources/css/concepts/classic.css' : null, 'resources/js/concepts/preview.js']))
</head>
<body id="top" class="stage concept-{{ $concept->value }}" data-direction="{{ $concept->value }}" data-catalog="{{ $content['catalog'] }}">
<a class="skip-link" href="#main">Skip to content</a>
{{ $slot }}
<x-ui.bag-drawer/>
<x-ui.toasts/>
@include('dev.concepts.shared.switcher')
</body>
</html>
