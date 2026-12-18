@extends('layouts.app')

@section('content')
    <h1>{{ $title }}</h1>
    <ul class="list-group col-md-6">
        @foreach ($categories as $category)
            <li class="list-group-item">
                <a href="{{ route('catalog.category', $category) }}">{{ $category }}</a>
            </li>
        @endforeach
    </ul>
@endsection
