@extends('admin.layout')

@section('title', $category->name)

@section('crumbs')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> /
    <a href="{{ route('admin.categories.index') }}">Categories</a> /
    <span>{{ $category->name }}</span>
@endsection

@section('content')
    <x-admin.titlebar :title="$category->name"/>
    <section class="admin-card">
        <p>Parent: {{ $category->parent?->name ?? 'None' }}</p>
        <p>Status: <x-admin.badge :value="$category->status->value"/></p>
        <p>{{ $category->description }}</p>
        <h2>Associated products</h2>
        @forelse ($category->products as $product)
            <p><a href="{{ route('admin.products.show', $product) }}">{{ $product->name }}</a></p>
        @empty
            <x-admin.empty>No products are assigned to this category.</x-admin.empty>
        @endforelse
        <p><a class="admin-btn" href="{{ route('admin.categories.edit', $category) }}">Edit</a></p>
    </section>
@endsection
