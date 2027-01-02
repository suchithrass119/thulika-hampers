@extends('admin.layout')

@section('title', $category->exists ? 'Edit category' : 'Add category')

@section('content')
    <h1>{{ $category->exists ? 'Edit category' : 'Add category' }}</h1>
    @if ($errors->any())
        <div class="field__error" role="alert">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif
    <form class="admin-form" method="post" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" enctype="multipart/form-data">
        @csrf
        @if ($category->exists)
            @method('PUT')
        @endif
        <x-ui.field id="name" label="Name" value="{{ old('name', $category->name) }}" required/>
        <x-ui.field id="slug" label="Slug" value="{{ old('slug', $category->slug) }}" required/>
        <x-ui.field id="description" label="Description" type="textarea">{{ old('description', $category->description) }}</x-ui.field>
        <div class="field">
            <label class="field__label" for="parent_id">Parent category</label>
            <select class="control" id="parent_id" name="parent_id">
                <option value="">None</option>
                @foreach ($parents as $parent)
                    <option value="{{ $parent->id }}" @selected((string) old('parent_id', $category->parent_id) === (string) $parent->id)>{{ $parent->name }}</option>
                @endforeach
            </select>
        </div>
        <x-ui.field id="sort_order" label="Display order" type="number" value="{{ old('sort_order', $category->sort_order ?? 0) }}"/>
        <div class="field">
            <label class="field__label" for="status">Status</label>
            <select class="control" id="status" name="status">
                @foreach (['active', 'disabled', 'archived'] as $status)
                    <option value="{{ $status }}" @selected(old('status', $category->status?->value ?? 'active') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label class="field__label" for="image">Category image</label>
            <input class="control" id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp">
        </div>
        <x-ui.field id="image_alt" label="Image description" value="{{ old('image_alt', $category->image_alt) }}"/>
        <x-ui.button type="submit">Save category</x-ui.button>
    </form>
    @if ($category->exists)
        <form method="post" action="{{ route('admin.categories.archive', $category) }}">
            @csrf
            <x-ui.button type="submit" variant="secondary">Archive category</x-ui.button>
        </form>
    @endif
@endsection
