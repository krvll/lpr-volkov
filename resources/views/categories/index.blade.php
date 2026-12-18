@extends('layouts.app')

@section('content')
    <h1>{{ $title }}</h1>
    <table class="table table-striped align-middle w-auto">
        <tr><th>#</th><th>Название</th><th>Slug</th><th>Товаров</th><th></th></tr>
        @foreach ($categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>
                    <a href="{{ route('products.index', ['category_id' => $category->id]) }}">{{ $category->name }}</a>
                </td>
                <td>{{ $category->slug }}</td>
                <td>{{ $category->products_count }}</td>
                <td>
                    <form method="POST" action="{{ route('categories.destroy', $category) }}"
                          onsubmit="return confirm('Удалить категорию?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Удалить</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection
