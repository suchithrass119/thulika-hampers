@extends('admin.layout')

@section('title', $product->exists ? 'Edit product' : 'Add product')

@section('content')
    <h1>{{ $product->exists ? 'Edit product' : 'Add product' }}</h1>
    @if ($errors->any())
        <div class="field__error" role="alert">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif
    <form class="admin-form" method="post" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
        @csrf
        @if ($product->exists)
            @method('PUT')
        @endif
        <x-ui.field id="name" label="Name" value="{{ old('name', $product->name) }}" required/>
        <x-ui.field id="slug" label="Slug" value="{{ old('slug', $product->slug) }}" required/>
        <x-ui.field id="summary" label="Summary" value="{{ old('summary', $product->summary) }}"/>
        <x-ui.field id="description" label="Description" type="textarea">{{ old('description', $product->description) }}</x-ui.field>
        <x-ui.field id="sku" label="SKU" value="{{ old('sku', $product->defaultVariant?->sku) }}" required/>
        <x-ui.field id="price" label="Selling price (₹)" value="{{ old('price', $product->defaultVariant ? \App\Support\Money::paiseToRupeesInput($product->defaultVariant->price_paise) : '') }}" required/>
        <x-ui.field id="compare_at" label="Regular price if discounted (₹)" value="{{ old('compare_at', $product->defaultVariant?->compare_at_paise ? \App\Support\Money::paiseToRupeesInput($product->defaultVariant->compare_at_paise) : '') }}"/>
        <x-ui.field id="stock" label="Stock" type="number" value="{{ old('stock', $product->defaultVariant?->stock_on_hand ?? 0) }}" min="0" required/>
        <div class="field">
            <label class="field__label" for="status">Status</label>
            <select class="control" id="status" name="status">
                @foreach (['draft', 'active', 'archived'] as $status)
                    <option value="{{ $status }}" @selected(old('status', $product->status?->value ?? 'draft') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <label><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))> Featured</label>
        <label><input type="checkbox" name="is_customizable" value="1" @checked(old('is_customizable', $product->is_customizable))> Customizable</label>
        <label><input type="checkbox" name="is_demo" value="1" @checked(old('is_demo', $product->is_demo))> Demonstration product</label>
        <label><input type="checkbox" name="made_to_order" value="1" @checked(old('made_to_order', $product->defaultVariant?->made_to_order))> Made to order</label>
        <x-ui.field id="sort_order" label="Display order" type="number" value="{{ old('sort_order', $product->sort_order ?? 0) }}"/>
        <fieldset>
            <legend>Categories</legend>
            @foreach ($categories as $category)
                <label><input type="checkbox" name="categories[]" value="{{ $category->id }}" @checked(in_array($category->id, old('categories', $product->exists ? $product->categories->pluck('id')->all() : []), true))> {{ $category->name }}</label>
            @endforeach
        </fieldset>
        <fieldset>
            <legend>Occasions</legend>
            @foreach ($occasions as $occasion)
                <label><input type="checkbox" name="occasions[]" value="{{ $occasion->id }}" @checked(in_array($occasion->id, old('occasions', $product->exists ? $product->occasions->pluck('id')->all() : []), true))> {{ $occasion->name }}</label>
            @endforeach
        </fieldset>
        <fieldset>
            <legend>Collections</legend>
            @foreach ($collections as $collection)
                <label><input type="checkbox" name="collections[]" value="{{ $collection->id }}" @checked(in_array($collection->id, old('collections', $product->exists ? $product->collections->pluck('id')->all() : []), true))> {{ $collection->name }}</label>
            @endforeach
        </fieldset>
        <x-ui.button type="submit">Save product</x-ui.button>
    </form>

    @if ($product->exists)
        <h2>Images</h2>
        <div class="admin-images">
            @foreach ($product->images as $image)
                <figure>
                    <img src="{{ $image->url('thumb') }}" alt="{{ $image->alt_text }}" width="120" height="120">
                    <form method="post" action="{{ route('admin.products.images.destroy', [$product, $image]) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn--secondary" type="submit">Remove</button>
                    </form>
                </figure>
            @endforeach
        </div>
        <form class="admin-form" method="post" action="{{ route('admin.products.images.store', $product) }}" enctype="multipart/form-data">
            @csrf
            <div class="field">
                <label class="field__label" for="image">Photograph</label>
                <input class="control" id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" required>
            </div>
            <x-ui.field id="alt_text" label="Image description" required/>
            <x-ui.button type="submit">Upload image</x-ui.button>
        </form>
        <form method="post" action="{{ route('admin.products.archive', $product) }}">
            @csrf
            <x-ui.button type="submit" variant="secondary">Archive product</x-ui.button>
        </form>
    @endif
@endsection
