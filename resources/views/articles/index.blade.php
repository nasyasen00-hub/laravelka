@extends('layouts.app')

@section('title', 'Все новости')

@section('content')
    <h1>Все новости</h1>

    @if ($articles->isEmpty())
        <p>Пока нет ни одной новости.</p>
    @else
        <div style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center;">
            @foreach ($articles as $article)
                <div style="background: #fff; border-radius: 8px; padding: 16px; width: 300px; box-shadow: 0 2px 10px rgba(107, 31, 56, 0.1); text-align: left;">
                    <img src="{{ asset($article->preview_image) }}" alt="{{ $article->title }}" style="width: 100%; border-radius: 4px;">
                    <h3 style="color: #6b1f38; margin-top: 10px;">{{ $article->title }}</h3>
                    <p style="font-size: 14px; color: #666;">{{ Str::limit($article->content, 100) }}</p>
                    <a href="{{ route('articles.show', $article) }}" style="color: #8b2a4a; font-weight: bold;">Читать далее</a>
                </div>
            @endforeach
        </div>
    @endif
@endsection