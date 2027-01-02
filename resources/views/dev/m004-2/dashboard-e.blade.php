@extends('admin.layout')

@section('title', 'Dashboard E preview')
@section('body-class', 'm42-dash m42-dash-e'.($device ? ' m42-force-'.$device : ''))

@push('head')
    @vite(['resources/css/m004-2/preview-chrome.css', 'resources/css/m004-2/dashboard-e.css', 'resources/js/dashboard-preview.js'])
@endpush

@section('crumbs')
    <span>Dashboard preview E</span>
@endsection

@section('content')
    @include('dev.m004-2.partials.dashboard-banner')
    @php
        $lead = $featuredProducts->first() ?? $recentProducts->first();
    @endphp
    <div class="edit">
        <section class="edit-spread">
            <figure class="edit-lead">
                @if ($lead?->primaryImage)
                    <img src="{{ $lead->primaryImage->url('card') }}" alt="{{ $lead->name }}" width="640" height="480">
                @endif
                <figcaption>{{ $lead?->name }}@if ($lead?->is_demo) (sample)@endif</figcaption>
            </figure>
            <div class="edit-copy">
                <p class="edit-kicker">Catalogue notes · {{ now()->timezone(config('app.timezone'))->format('F Y') }}</p>
                <h1>The working collection</h1>
                <p class="edit-lede">A private reading of the current Thulika Hampers catalogue.</p>
                <dl class="edit-stats">
                    <div><dt>Products</dt><dd>{{ $totalProducts }}</dd></div>
                    <div><dt>Active</dt><dd>{{ $activeProducts }}</dd></div>
                    <div><dt>Featured</dt><dd>{{ $featuredCount }}</dd></div>
                    <div><dt>Low stock</dt><dd>{{ $lowStockProducts }}</dd></div>
                </dl>
            </div>
        </section>
        <section class="edit-gallery" aria-label="Featured products">
            @foreach ($featuredProducts as $product)
                <a href="{{ route('admin.products.show', $product) }}">
                    @if ($product->primaryImage)
                        <img src="{{ $product->primaryImage->url('card') }}" alt="{{ $product->name }}" width="420" height="320">
                    @endif
                    <span>{{ $product->name }}</span>
                </a>
            @endforeach
        </section>
        <div class="edit-lower">
            <section>
                <h2>Collections</h2>
                <ol>
                    @foreach ($collections as $collection)
                        <li>
                            <a href="{{ route('admin.collections.show', $collection) }}">{{ $collection->name }}</a>
                            <span>{{ $collection->products_count }} pieces</span>
                        </li>
                    @endforeach
                </ol>
            </section>
            <section>
                <h2>Low stock</h2>
                @forelse ($lowStockItems as $product)
                    <p><a href="{{ route('admin.products.show', $product) }}">{{ $product->name }}</a> has {{ $product->defaultVariant?->stock_on_hand }} remaining.</p>
                @empty
                    <p>The catalogue currently has no low-stock pieces.</p>
                @endforelse
                <h2>Recent activity</h2>
                <ul class="edit-activity">
                    @foreach ($recentActivity as $entry)
                        <li>{{ $entry->created_at?->timezone(config('app.timezone'))->format('d M') }} · {{ $entry->action }}</li>
                    @endforeach
                </ul>
            </section>
        </div>
        <nav class="edit-actions" aria-label="Quick management">
            <a href="{{ route('admin.products.create') }}">Compose a product</a>
            <a href="{{ route('admin.collections.create') }}">Add a collection</a>
            <a href="{{ route('admin.inventory.index') }}">Review inventory</a>
        </nav>
    </div>
@endsection
