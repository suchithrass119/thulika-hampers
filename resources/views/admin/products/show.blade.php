@extends('admin.layout')

@section('title', $product->name)

@section('crumbs')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> /
    <a href="{{ route('admin.products.index') }}">Products</a> /
    <span>{{ $product->name }}</span>
@endsection

@section('content')
    <x-admin.titlebar :title="$product->name"/>
    <section class="admin-card">
        <p>Status: <x-admin.badge :value="$product->status->value"/></p>
        <p>SKU: {{ $product->defaultVariant?->sku }}</p>
        <p>Price: {{ $product->defaultVariant ? \App\Support\Money::format($product->defaultVariant->price_paise) : '—' }}</p>
        <p>Stock: {{ $product->defaultVariant?->stock_on_hand }}</p>
        <p>{{ $product->summary }}</p>
        <p>{{ $product->description }}</p>
        <p>Categories: {{ $product->categories->pluck('name')->join(', ') ?: 'None' }}</p>
        <p>Occasions: {{ $product->occasions->pluck('name')->join(', ') ?: 'None' }}</p>
        <p>Collections: {{ $product->collections->pluck('name')->join(', ') ?: 'None' }}</p>
        <div class="admin-images">
            @foreach ($product->images as $image)
                <img src="{{ $image->url('card') }}" alt="{{ $image->alt_text }}" width="180" height="180">
            @endforeach
        </div>
        <p><a class="admin-btn" href="{{ route('admin.products.edit', $product) }}">Edit</a></p>
    </section>
@endsection
