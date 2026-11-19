@extends('layouts.app')

@section('title', $article->title)

@section('content')
    <h1>{{ $article->title }}</h1>
    <p class="muted">{{ $article->created_at->format('d.m.Y H:i') }}</p>

    <img src="{{ asset($article->full_image) }}" alt="{{ $article->title }}"
         style="max-width: 100%; border-radius: 8px; margin: 16px 0;">

    <p style="text-align: left; white-space: pre-line;">{{ $article->content }}</p>

    <p>
        <a href="{{ route('articles.edit', $article) }}" class="btn btn-small">Редактировать</a>
        <a href="{{ route('articles.index') }}">← К списку</a>
    </p>
@endsection