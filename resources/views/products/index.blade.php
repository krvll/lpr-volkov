@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h1>{{ $title }}</h1>
        <a href="{{ route('products.create') }}" class="btn btn-success align-self-center">+ Добавить</a>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-auto">
            <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Название товара...">
        </div>
        <div class="col-auto">
            <select name="category_id" class="form-select">
                <option value="">Все категории</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <select name="is_active" class="form-select">
                <option value="">Любой статус</option>
                <option value="1" @selected(request('is_active') === '1')>В продаже</option>
                <option value="0" @selected(request('is_active') === '0')>Снят с продажи</option>
            </select>
        </div>
        <div class="col-auto"><button class="btn btn-secondary">Найти</button></div>
    </form>

    <table class="table table-striped align-middle">
        <tr>
            <th>#</th><th>Название</th><th>Категория</th><th>Артикул</th><th>Цена</th><th>Остаток</th><th></th><th></th>
        </tr>
        @forelse ($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>
                    {{ $product->name }}
                    @foreach ($product->tags as $tag)
                        <span class="badge text-bg-info">{{ $tag->name }}</span>
                    @endforeach
                </td>
                <td>{{ $product->category->name }}</td>
                <td class="text-nowrap">{{ $product->sku }}</td>
                <td class="text-nowrap">{{ number_format($product->price, 2, ',', ' ') }} ₽</td>
                <td class="text-nowrap">{{ $product->stock }} шт.</td>
                <td>
                    @if ($product->is_active)
                        <span class="badge bg-success">В продаже</span>
                    @else
                        <span class="badge bg-secondary">Снят с продажи</span>
                    @endif
                </td>
                <td class="text-end text-nowrap">
                    <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary">Изменить</a>
                    <form method="POST" action="{{ route('products.destroy', $product) }}" class="d-inline"
                          onsubmit="return confirm('Удалить запись?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Удалить</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-muted">Ничего не найдено.</td></tr>
        @endforelse
    </table>

    {{ $products->links() }}
@endsection
