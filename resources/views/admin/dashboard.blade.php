@extends('admin.layout')

@section('title', 'Catalogue admin')

@section('content')
    <h1>Catalogue admin</h1>
    <p>Manage categories and products for the local development shop.</p>
    <ul>
        <li>{{ $productCount }} products</li>
        <li>{{ $categoryCount }} categories</li>
    </ul>
    <p><a class="btn btn--primary" href="{{ route('admin.products.create') }}">Add a product</a></p>
@endsection
