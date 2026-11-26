@extends('layouts.app')

@section('title', 'Редактировать комментарий')

@section('content')
    <h1>Редактировать комментарий</h1>

    @if ($errors->any())
        <div class="alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('comments.update', $comment) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Текст комментария</label>
            <textarea name="text" rows="5" required>{{ old('text', $comment->text) }}</textarea>
        </div>
        <button type="submit" class="btn">Сохранить</button>
        <a href="{{ route('articles.show', $comment->article_id) }}">Отмена</a>
    </form>
@endsection