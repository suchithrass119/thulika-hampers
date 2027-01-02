@extends('admin.layout')

@section('title', 'Dashboard F preview')
@section('body-class', 'm42-dash m42-dash-f'.($device ? ' m42-force-'.$device : ''))

@push('head')
    @vite(['resources/css/m004-2/preview-chrome.css', 'resources/css/m004-2/dashboard-f.css', 'resources/js/dashboard-preview.js'])
@endpush

@section('crumbs')
    <span>Dashboard preview F</span>
@endsection

@section('content')
    @include('dev.m004-2.partials.dashboard-banner')
    <div class="bento">
        <header class="bento-head">
            <h1>Catalogue board</h1>
            <p>{{ now()->timezone(config('app.timezone'))->format('l, d F Y') }}</p>
        </header>
        <div class="bento-grid">
            <article class="bento-tile bento-tile--kpi">
                <span>Products</span><strong>{{ $totalProducts }}</strong>
            </article>
            <article class="bento-tile bento-tile--kpi">
                <span>Active</span><strong>{{ $activeProducts }}</strong>
            </article>
            <article class="bento-tile bento-tile--kpi">
                <span>Low stock</span><strong>{{ $lowStockProducts }}</strong>
            </article>
            <article class="bento-tile bento-tile--kpi">
                <span>Sold out</span><strong>{{ $outOfStockProducts }}</strong>
            </article>
            <section class="bento-tile bento-tile--inventory" x-data="inventoryBoard">
                <h2>Inventory overview</h2>
                <div class="bento-tabs" role="tablist" aria-label="Inventory groups">
                    <button type="button" role="tab" x-on:click="showLow" x-bind:aria-selected="lowSelected">Low stock</button>
                    <button type="button" role="tab" x-on:click="showIn" x-bind:aria-selected="inSelected">In stock</button>
                    <button type="button" role="tab" x-on:click="showOut" x-bind:aria-selected="outSelected">Sold out</button>
                </div>
                <ul x-show="lowOpen">
                    @forelse ($lowStockItems as $product)
                        <li><a href="{{ route('admin.products.show', $product) }}">{{ $product->name }}</a><span>{{ $product->defaultVariant?->stock_on_hand }} left</span></li>
                    @empty
                        <li>No low-stock products.</li>
                    @endforelse
                </ul>
                <ul x-show="inOpen" x-cloak>
                    @forelse ($inStockItems as $product)
                        <li><a href="{{ route('admin.products.show', $product) }}">{{ $product->name }}</a><span>{{ $product->defaultVariant?->stock_on_hand }}</span></li>
                    @empty
                        <li>No in-stock products.</li>
                    @endforelse
                </ul>
                <ul x-show="outOpen" x-cloak>
                    @forelse ($soldOutItems as $product)
                        <li><a href="{{ route('admin.products.show', $product) }}">{{ $product->name }}</a><span>Sold out</span></li>
                    @empty
                        <li>No sold-out products.</li>
                    @endforelse
                </ul>
            </section>
            <section class="bento-tile bento-tile--photos">
                <h2>Product previews</h2>
                <div class="bento-photos">
                    @foreach ($recentProducts as $product)
                        <a href="{{ route('admin.products.show', $product) }}">
                            @if ($product->primaryImage)
                                <img src="{{ $product->primaryImage->url('thumb') }}" alt="{{ $product->name }}" width="160" height="120">
                            @endif
                            <span>{{ $product->name }}</span>
                        </a>
                    @endforeach
                </div>
            </section>
            <section class="bento-tile bento-tile--activity">
                <h2>Recent activity</h2>
                <ul>
                    @foreach ($recentActivity as $entry)
                        <li><span>{{ $entry->created_at?->timezone(config('app.timezone'))->format('d M H:i') }}</span>{{ $entry->action }}</li>
                    @endforeach
                </ul>
            </section>
            <nav class="bento-tile bento-tile--actions" aria-label="Quick management">
                <h2>Manage</h2>
                <a href="{{ route('admin.products.create') }}">Add product</a>
                <a href="{{ route('admin.categories.create') }}">Add category</a>
                <a href="{{ route('admin.inventory.index') }}">Inventory</a>
            </nav>
        </div>
    </div>
@endsection
