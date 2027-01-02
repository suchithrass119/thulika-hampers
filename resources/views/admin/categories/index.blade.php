@extends('admin.layout')

@section('title', 'Categories')

@section('content')
    <h1>Categories</h1>
    <p><a class="btn btn--primary" href="{{ route('admin.categories.create') }}">Add a category</a></p>
    <table class="admin-table">
        <thead><tr><th>Name</th><th>Parent</th><th>Status</th><th></th></tr></thead>
        <tbody>
            @foreach ($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->parent?->name }}</td>
                    <td>{{ $category->status->value }}</td>
                    <td><a href="{{ route('admin.categories.edit', $category) }}">Edit</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
