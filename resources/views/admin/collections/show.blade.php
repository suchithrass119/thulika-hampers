@extends('admin.layout')

@section('title', $collection->name)

@section('crumbs')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> /
    <a href="{{ route('admin.collections.index') }}">Collections</a> /
    <span>{{ $collection->name }}</span>
@endsection

@section('content')
    <x-admin.titlebar :title="$collection->name"/>
    <x-admin.card>
        <p>{{ $collection->tagline }}</p>
        <p>Type: {{ ucfirst($collection->type->value) }} curated edit</p>
        <p>Status: <x-admin.badge :value="$collection->status->value"/></p>
        @if ($collection->is_demo)
            <p>This is demonstration collection data, not sales figures.</p>
        @endif
        <h2>Associated products</h2>
        @forelse ($collection->products as $product)
            <p><a href="{{ route('admin.products.show', $product) }}">{{ $product->name }}</a></p>
        @empty
            <x-admin.empty>No products are assigned to this collection.</x-admin.empty>
        @endforelse
        <p><x-admin.button :href="route('admin.collections.edit', $collection)">Edit</x-admin.button></p>
    </x-admin.card>
@endsection
