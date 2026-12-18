@extends('layouts.app', ['title' => 'Страница не найдена'])

@section('content')
    <h1>404: страница не найдена</h1>
    <p>Запрошенный адрес <code>/{{ request()->path() }}</code> не существует.</p>
    <a href="{{ route('catalog.index') }}">&larr; К каталогу</a>
@endsection
