@extends('admin.layout')

@section('title', $product->exists ? 'Edit product' : 'Add product')

@section('crumbs')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> /
    <a href="{{ route('admin.products.index') }}">Products</a> /
    <span>{{ $product->exists ? 'Edit' : 'Add' }}</span>
@endsection

@section('content')
    <x-admin.titlebar :title="$product->exists ? 'Edit product' : 'Add product'"/>
    @php
        $variant = $product->defaultVariant;
        $regular = old('regular_price', $variant?->compare_at_paise ? \App\Support\Money::paiseToRupeesInput($variant->compare_at_paise) : ($variant ? \App\Support\Money::paiseToRupeesInput($variant->price_paise) : ''));
        $discounted = old('discounted_price', $variant?->compare_at_paise ? \App\Support\Money::paiseToRupeesInput($variant->price_paise) : '');
    @endphp
    <form class="admin-form admin-form--grid" method="post" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" data-admin-busy>
        @csrf
        @if ($product->exists)
            @method('PUT')
        @endif
        <section>
            <h2>Basic information</h2>
            <x-ui.field id="name" label="Product name" value="{{ old('name', $product->name) }}" required/>
            <x-ui.field id="slug" label="Product slug" value="{{ old('slug', $product->slug) }}" required/>
            <x-ui.field id="sku" label="SKU" value="{{ old('sku', $variant?->sku) }}" required/>
            <x-ui.field id="summary" label="Short description" value="{{ old('summary', $product->summary) }}"/>
            <x-ui.field id="description" label="Detailed description" type="textarea">{{ old('description', $product->description) }}</x-ui.field>
            <div class="field">
                <label class="field__label" for="status">Product status</label>
                <select class="control" id="status" name="status">
                    @foreach (['draft', 'active', 'archived'] as $status)
                        <option value="{{ $status }}" @selected(old('status', $product->status?->value ?? 'draft') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
        </section>
        <section>
            <h2>Classification</h2>
            <div class="admin-checks">
                <p>Categories</p>
                @foreach ($categories as $category)
                    <label><input type="checkbox" name="categories[]" value="{{ $category->id }}" @checked(in_array($category->id, old('categories', $product->exists ? $product->categories->pluck('id')->all() : []), true))> {{ $category->name }}</label>
                @endforeach
            </div>
            <div class="admin-checks">
                <p>Occasions</p>
                @foreach ($occasions as $occasion)
                    <label><input type="checkbox" name="occasions[]" value="{{ $occasion->id }}" @checked(in_array($occasion->id, old('occasions', $product->exists ? $product->occasions->pluck('id')->all() : []), true))> {{ $occasion->name }}</label>
                @endforeach
            </div>
            <div class="admin-checks">
                <p>Collections</p>
                @foreach ($collections as $collection)
                    <label><input type="checkbox" name="collections[]" value="{{ $collection->id }}" @checked(in_array($collection->id, old('collections', $product->exists ? $product->collections->pluck('id')->all() : []), true))> {{ $collection->name }}@if ($collection->is_demo) (sample)@endif</label>
                @endforeach
            </div>
            <label><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))> Featured product</label>
            <label><input type="checkbox" name="is_customizable" value="1" @checked(old('is_customizable', $product->is_customizable))> Customizable product</label>
            <label><input type="checkbox" name="is_demo" value="1" @checked(old('is_demo', $product->is_demo))> Demonstration product</label>
        </section>
        <section>
            <h2>Pricing</h2>
            <x-ui.field id="regular_price" label="Regular price (₹)" value="{{ $regular }}" required/>
            <x-ui.field id="discounted_price" label="Discounted price (₹)" value="{{ $discounted }}" help="Leave blank when the regular price is the selling price. The server stores integer paise."/>
        </section>
        <section>
            <h2>Inventory</h2>
            <x-ui.field id="stock" label="Stock quantity" type="number" value="{{ old('stock', $variant?->stock_on_hand ?? 0) }}" min="0" required/>
            <label><input type="checkbox" name="made_to_order" value="1" @checked(old('made_to_order', $variant?->made_to_order))> Made to order</label>
            @if ($variant)
                <p>Availability: {{ $variant->availability()->label() }}</p>
                @if ($variant->availability() === \App\Modules\Catalog\Enums\Availability::LowStock)
                    <p class="admin-alert admin-alert--error">This product is at or below its low-stock threshold.</p>
                @endif
            @endif
        </section>
        <section class="admin-form__span">
            <h2>Publication</h2>
            <x-ui.field id="sort_order" label="Display order" type="number" value="{{ old('sort_order', $product->sort_order ?? 0) }}"/>
            <p>Draft and archived products stay hidden from the public catalogue.</p>
        </section>
        <button class="admin-btn admin-form__span" type="submit">Save product</button>
    </form>

    @if ($product->exists)
        <section class="admin-card">
            <h2>Images</h2>
            <div class="admin-images">
                @foreach ($product->images as $image)
                    <figure>
                        <img src="{{ $image->url('thumb') }}" alt="{{ $image->alt_text }}" width="120" height="120">
                        <figcaption>{{ $image->alt_text }}</figcaption>
                        <button class="admin-btn admin-btn--ghost" type="button" data-confirm="remove-image-{{ $image->id }}">Remove</button>
                        <x-admin.confirm id="remove-image-{{ $image->id }}" title="Remove this image?" :action="route('admin.products.images.destroy', [$product, $image])" method="delete" submit="Remove"/>
                    </figure>
                @endforeach
            </div>
            @if ($product->images->isNotEmpty())
                <form method="post" action="{{ route('admin.products.images.order', $product) }}" class="admin-form">
                    @csrf
                    <p>Image display order. Position 1 is the main product image.</p>
                    @foreach ($product->images as $image)
                        <label>
                            {{ $image->alt_text }}
                            <input class="control" type="number" name="order[{{ $image->id }}]" value="{{ $loop->iteration }}" min="1" max="20" required>
                        </label>
                    @endforeach
                    <button class="admin-btn" type="submit">Save image order</button>
                </form>
            @endif
            <form class="admin-form" method="post" action="{{ route('admin.products.images.store', $product) }}" enctype="multipart/form-data" data-admin-busy>
                @csrf
                <div class="field">
                    <label class="field__label" for="images">Photographs</label>
                    <input class="control" id="images" name="images[]" type="file" accept="image/jpeg,image/png,image/webp" multiple data-image-preview="image-preview" required>
                </div>
                <div class="admin-preview" id="image-preview" aria-live="polite"></div>
                <x-ui.field id="alt_text" label="Alternative text" required/>
                <button class="admin-btn" type="submit">Upload images</button>
            </form>
        </section>
        @if ($product->status->value === 'archived')
            <button class="admin-btn" type="button" data-confirm="restore-product">Restore product</button>
            <x-admin.confirm id="restore-product" title="Restore this product as a draft?" :action="route('admin.products.restore', $product)" submit="Restore"/>
        @else
            <button class="admin-btn admin-btn--ghost" type="button" data-confirm="archive-product">Archive product</button>
            <x-admin.confirm id="archive-product" title="Archive this product?" :action="route('admin.products.archive', $product)" submit="Archive">
                <p>Archived products leave the public shop.</p>
            </x-admin.confirm>
        @endif
    @endif
@endsection
