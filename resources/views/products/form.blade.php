@extends('layouts.app')

@section('content')
    <h1>{{ $title }}</h1>
    <form method="POST" class="col-lg-8"
          action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">
        @csrf
        @if ($product->exists) @method('PUT') @endif

        <label class="form-label">Категория</label>
        <select name="category_id" class="form-select mb-2 @error('category_id') is-invalid @enderror">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <div class="invalid-feedback mb-2">{{ $message }}</div> @enderror

        <label class="form-label">Название</label>
        <input name="name" value="{{ old('name', $product->name) }}"
               class="form-control @error('name') is-invalid @enderror">
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <label class="form-label mt-2">Описание</label>
        <textarea name="description" rows="3"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <label class="form-label mt-2">Артикул (SKU)</label>
        <input name="sku" value="{{ old('sku', $product->sku) }}" placeholder="XM-RVC10"
               class="form-control @error('sku') is-invalid @enderror">
        @error('sku') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <div class="row">
            <div class="col">
                <label class="form-label mt-2">Цена, ₽</label>
                <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}"
                       class="form-control @error('price') is-invalid @enderror">
                @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col">
                <label class="form-label mt-2">Остаток, шт.</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}"
                       class="form-control @error('stock') is-invalid @enderror">
                @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-check my-3">
            <input type="checkbox" name="is_active" value="1" id="is_active" class="form-check-input"
                   @checked(old('is_active', $product->is_active))>
            <label class="form-check-label" for="is_active">В продаже</label>
        </div>

        @php($checkedTags = old('tags', $product->tags->pluck('id')->all()))
        <div class="mb-3">
            <div class="form-label">Метки</div>
            @foreach ($tags as $tag)
                <div class="form-check form-check-inline">
                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}" id="tag{{ $tag->id }}"
                           class="form-check-input" @checked(in_array($tag->id, $checkedTags))>
                    <label class="form-check-label" for="tag{{ $tag->id }}">{{ $tag->name }}</label>
                </div>
            @endforeach
            @error('tags.*') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <button class="btn btn-primary">Сохранить</button>
        <a href="{{ route('products.index') }}" class="btn btn-link">Отмена</a>
    </form>
@endsection
