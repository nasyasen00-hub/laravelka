@extends('layouts.app')

@section('title', $article->title)

@section('content')
    <h1>{{ $article->title }}</h1>
    <p class="muted">{{ $article->created_at->format('d.m.Y H:i') }}</p>

    <img src="{{ asset($article->full_image) }}" alt="{{ $article->title }}"
         style="max-width: 100%; border-radius: 8px; margin: 16px 0;">

    <p style="text-align: left; white-space: pre-line;">{{ $article->content }}</p>

    <p>
        @can('update', $article)
            <a href="{{ route('articles.edit', $article) }}" class="btn btn-small">Редактировать</a>
        @endcan
        <a href="{{ route('articles.index') }}">← К списку</a>
    </p>


    
    <section style="margin-top: 40px; text-align: left;">
        <h2>Комментарии ({{ $article->comments->count() }})</h2>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @forelse ($article->comments as $comment)
            <div class="card" style="flex-direction: column;">
                <p style="margin: 0 0 8px;">{{ $comment->text }}</p>
                <p class="muted" style="margin: 0 0 8px;">
                    {{ $comment->user?->name ?? 'Автор неизвестен' }},
                    {{ $comment->created_at->format('d.m.Y H:i') }}
                </p>
                <div class="card-actions" style="margin: 0;">
                    @can('update-comment', $comment)
                        <a href="{{ route('comments.edit', $comment) }}" class="btn btn-small">Редактировать</a>
                    @endcan
                    @can('delete-comment', $comment)
                        <form action="{{ route('comments.destroy', $comment) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-small"
                                    onclick="return confirm('Удалить комментарий?')">Удалить</button>
                        </form>
                    @endcan
                </div>
            </div>
        @empty
            <p>Комментариев пока нет. Будь первым!</p>
        @endforelse




        <h3 style="margin-top: 24px;">Добавить комментарий</h3>

        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('comments.store', $article) }}" method="POST">
            @csrf
            <div class="form-group">
                <textarea name="text" rows="4" required
                        placeholder="Ваш комментарий...">{{ old('text') }}</textarea>
            </div>
            <button type="submit" class="btn">Отправить</button>
        </form>
    </section>
@endsection

