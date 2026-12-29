@props(['concept', 'part' => 'wordmark', 'tone' => 'light', 'alt' => 'Thulika Hampers'])

{{-- Logos are shown as images, so an SVG file can never run a script in the page. --}}
<img {{ $attributes }} src="{{ asset("brand/{$concept->value}-{$part}-{$tone}.svg") }}" alt="{{ $alt }}" @if ($part === 'wordmark') width="{{ ['brush' => 340, 'ribbon' => 398, 'note' => 420][$concept->value] }}" height="{{ ['brush' => 142, 'ribbon' => 174, 'note' => 124][$concept->value] }}" @else width="100" height="100" @endif>
