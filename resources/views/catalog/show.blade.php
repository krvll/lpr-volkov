@extends('layouts.app')

@section('content')
    <h1>{{ $product['name'] }}</h1>
    <dl class="row">
        <dt class="col-sm-3">Код</dt>
        <dd class="col-sm-9">{{ $product['code'] }}</dd>
        <dt class="col-sm-3">Артикул (SKU)</dt>
        <dd class="col-sm-9">{{ $product['sku'] }}</dd>
        <dt class="col-sm-3">Категория</dt>
        <dd class="col-sm-9">
            <a href="{{ route('catalog.category', $product['category']) }}">{{ $product['category'] }}</a>
        </dd>
        <dt class="col-sm-3">Цена</dt>
        <dd class="col-sm-9">{{ number_format($product['price'], 2, ',', ' ') }} ₽</dd>
        <dt class="col-sm-3">Остаток на складе</dt>
        <dd class="col-sm-9">{{ $product['stock'] }} шт.</dd>
        <dt class="col-sm-3">Статус</dt>
        <dd class="col-sm-9">
            @if ($product['is_active'])
                <span class="badge bg-success">В продаже</span>
            @else
                <span class="badge bg-secondary">Снят с продажи</span>
            @endif
        </dd>
    </dl>
    <a href="{{ route('catalog.index') }}">&larr; К каталогу</a>
@endsection
