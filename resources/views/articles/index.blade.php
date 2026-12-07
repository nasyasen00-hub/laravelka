@extends('layouts.app')

@section('title', 'Все новости')

@section('content')
    <h1>Все новости</h1>

    <p>
        <a href="{{ route('articles.create') }}" class="btn">+ Создать статью</a>
    </p>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @forelse ($articles as $article)
        <div class="card">
            <div class="card-image">
                <a href="{{ route('articles.show', $article) }}">
                    <img src="{{ asset($article->preview_image) }}" alt="{{ $article->title }}">
                </a>
            </div>
            <div>
                <h3><a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a></h3>
                <p>{{ \Illuminate\Support\Str::limit($article->content, 120) }}</p>
                <p class="muted">{{ $article->created_at->format('d.m.Y H:i') }}</p>
                <p>
                    <div class="card-actions">
                        <a href="{{ route('articles.edit', $article) }}" class="btn btn-small">Редактировать</a>
                        
                        <form action="{{ route('articles.destroy', $article) }}" method="POST" style="margin: 0; display: inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-small"
                                    onclick="return confirm('Удалить статью?')">Удалить</button>
                        </form>
                    </div>
                </p>
            </div>
        </div>
    @empty
        <p>Пока нет ни одной статьи.</p>
    @endforelse

    @can('create', App\Models\Article::class)
        <a href="{{ route('articles.create') }}" class="btn">+ Создать статью</a>
    @endcan

    <div class="card-actions">
        @can('update', $article)
            <a href="{{ route('articles.edit', $article) }}" class="btn btn-small">Редактировать</a>
        @endcan

        @can('delete', $article)
            <form action="{{ route('articles.destroy', $article) }}" method="POST" style="margin: 0; display: inline-block;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-small"
                        onclick="return confirm('Удалить статью?')">Удалить</button>
            </form>
        @endcan
    </div>
    
    <div class="pagination-wrap">
        {{ $articles->onEachSide(1)->links('pagination::simple-default') }}
    </div>
@endsection