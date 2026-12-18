@extends('layouts.app')

@section('content')
    <h1>{{ $title }}</h1>
    <table class="table col-md-6 w-auto">
        <tr><th>Количество товаров</th><td>{{ $count }}</td></tr>
        <tr><th>Средняя цена</th><td>{{ number_format($avg, 2, ',', ' ') }} ₽</td></tr>
        <tr><th>Минимальная цена</th><td>{{ number_format($min, 2, ',', ' ') }} ₽</td></tr>
        <tr><th>Максимальная цена</th><td>{{ number_format($max, 2, ',', ' ') }} ₽</td></tr>
        <tr><th>Всего единиц на складе</th><td>{{ $stock }} шт.</td></tr>
    </table>
    <a href="{{ route('catalog.index') }}">&larr; К каталогу</a>
@endsection
