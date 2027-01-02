@extends('admin.layout')

@section('title', 'Search')

@section('crumbs')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> / <span>Search</span>
@endsection

@section('content')
    <x-admin.titlebar title="Catalogue search"/>
    <x-admin.card>
        @if ($search === '')
            <p>Enter a product, category, occasion or collection name.</p>
        @else
            <p>Results for “{{ $search }}”.</p>
            <h2>Products</h2>
            @forelse ($products as $product)
                <p><a href="{{ route('admin.products.show', $product) }}">{{ $product->name }}</a> · {{ $product->defaultVariant?->sku }}</p>
            @empty
                <p>No matching products.</p>
            @endforelse
            <h2>Categories</h2>
            @forelse ($categories as $category)
                <p><a href="{{ route('admin.categories.show', $category) }}">{{ $category->name }}</a></p>
            @empty
                <p>No matching categories.</p>
            @endforelse
            <h2>Occasions</h2>
            @forelse ($occasions as $occasion)
                <p><a href="{{ route('admin.occasions.show', $occasion) }}">{{ $occasion->name }}</a></p>
            @empty
                <p>No matching occasions.</p>
            @endforelse
            <h2>Collections</h2>
            @forelse ($collections as $collection)
                <p><a href="{{ route('admin.collections.show', $collection) }}">{{ $collection->name }}</a></p>
            @empty
                <p>No matching collections.</p>
            @endforelse
        @endif
    </x-admin.card>
@endsection
