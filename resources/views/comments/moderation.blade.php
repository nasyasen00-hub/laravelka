@extends('layouts.app')

@section('title', 'Модерация комментариев')

@section('content')
    <h1>Модерация комментариев</h1>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @forelse ($comments as $comment)
        <div class="card" style="flex-direction: column; gap: 0;">
            <p>{{ $comment->text }}</p>
            <p class="muted">
                {{ $comment->user?->name ?? 'Автор неизвестен' }},
                {{ $comment->created_at->format('d.m.Y H:i') }},
                статья <a href="{{ route('articles.show', $comment->article) }}">{{ $comment->article->title }}</a>
            </p>
            <div class="card-actions">
                <form action="{{ route('comments.accept', $comment) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-small">Принять</button>
                </form>
                <form action="{{ route('comments.reject', $comment) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-small"
                            onclick="return confirm('Отклонить комментарий? Он будет удалён.')">Отклонить</button>
                </form>
            </div>
        </div>
    @empty
        <p>Новых комментариев нет.</p>
    @endforelse
@endsection
