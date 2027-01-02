@extends('admin.layout')

@section('title', $product->name)

@section('content')
    <h1>{{ $product->name }}</h1>
    <p>Status: {{ $product->status->value }}</p>
    <p>SKU: {{ $product->defaultVariant?->sku }}</p>
    <p><a href="{{ route('admin.products.edit', $product) }}">Edit</a></p>
@endsection
