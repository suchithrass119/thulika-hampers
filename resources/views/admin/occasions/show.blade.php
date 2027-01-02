@extends('admin.layout')

@section('title', $occasion->name)

@section('crumbs')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> /
    <a href="{{ route('admin.occasions.index') }}">Occasions</a> /
    <span>{{ $occasion->name }}</span>
@endsection

@section('content')
    <x-admin.titlebar :title="$occasion->name"/>
    <section class="admin-card">
        <p>{{ $occasion->tagline }}</p>
        <p>Status: <x-admin.badge :value="$occasion->status->value"/></p>
        <h2>Associated products</h2>
        @forelse ($occasion->products as $product)
            <p><a href="{{ route('admin.products.show', $product) }}">{{ $product->name }}</a></p>
        @empty
            <x-admin.empty>No products are assigned to this occasion.</x-admin.empty>
        @endforelse
        <p><a class="admin-btn" href="{{ route('admin.occasions.edit', $occasion) }}">Edit</a></p>
    </section>
@endsection
