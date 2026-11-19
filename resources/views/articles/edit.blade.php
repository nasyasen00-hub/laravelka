@extends('layouts.app')

@section('title', 'Редактировать статью')

@section('content')
    <h1>Редактировать статью</h1>

    @if ($errors->any())
        <div class="alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('articles.update', $article) }}" method="POST" class="article-form">
        @csrf
        @method('PUT')
        @include('articles._form', ['article' => $article])
        <button type="submit" class="btn">Обновить</button>
        <a href="{{ route('articles.index') }}">Отмена</a>
    </form>
@endsection