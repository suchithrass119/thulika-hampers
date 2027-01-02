@extends('admin.layout')

@section('title', 'Products')

@section('content')
    <h1>Products</h1>
    <p><a class="btn btn--primary" href="{{ route('admin.products.create') }}">Add a product</a></p>
    @if ($products->isEmpty())
        <p>No products yet.</p>
    @else
        <table class="admin-table">
            <thead>
                <tr><th>Name</th><th>SKU</th><th>Status</th><th>Price</th><th>Stock</th><th></th></tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->name }}@if ($product->is_demo) (sample)@endif</td>
                        <td>{{ $product->defaultVariant?->sku }}</td>
                        <td>{{ $product->status->value }}</td>
                        <td>{{ $product->defaultVariant ? \App\Support\Money::format($product->defaultVariant->price_paise) : '—' }}</td>
                        <td>{{ $product->defaultVariant?->stock_on_hand }}</td>
                        <td><a href="{{ route('admin.products.edit', $product) }}">Edit</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $products->links() }}
    @endif
@endsection
