@extends('layouts.app')

@section('title', 'Создать статью')

@section('content')
    <h1>Создать статью</h1>

    @if ($errors->any())
        <div class="alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('articles.store') }}" method="POST" class="article-form">
        @csrf
        @include('articles._form', ['article' => null])
        <button type="submit" class="btn">Сохранить</button>
        <a href="{{ route('articles.index') }}">Отмена</a>
    </form>
@endsection