@extends('layouts.app')

@section('content')
    <h1>{{ $title }}</h1>

    <form method="GET" action="{{ route('catalog.index') }}" class="row g-2 mb-3">
        <div class="col-auto">
            <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Название товара...">
        </div>
        <div class="col-auto">
            <select name="sort" class="form-select">
                <option value="name" @selected($sort === 'name')>По названию</option>
                <option value="price" @selected($sort === 'price')>По цене</option>
                <option value="stock" @selected($sort === 'stock')>По остатку</option>
            </select>
        </div>
        <div class="col-auto"><button class="btn btn-secondary">Найти</button></div>
    </form>

    <table class="table align-middle">
        <tr>
            <th>№</th><th>Название</th><th>Категория</th><th>Цена</th><th>Остаток</th><th></th>
        </tr>
        @forelse ($products as $product)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><a href="{{ route('catalog.show', ['id' => $product['id']]) }}">{{ $product['name'] }}</a></td>
                <td><a href="{{ route('catalog.category', $product['category']) }}">{{ $product['category'] }}</a></td>
                <td>{{ number_format($product['price'], 2, ',', ' ') }} ₽</td>
                <td>{{ $product['stock'] }} шт.</td>
                <td>
                    @if ($product['is_active'])
                        <span class="badge bg-success">В продаже</span>
                    @else
                        <span class="badge bg-secondary">Снят с продажи</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-muted">Ничего не найдено.</td></tr>
        @endforelse
    </table>
@endsection
