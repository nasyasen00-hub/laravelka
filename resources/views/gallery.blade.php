@extends('layouts.app')

@section('title', 'Галерея')

@section('content')
    <h1>Галерея</h1>

    @foreach ($articles as $article)
        <div style="margin-bottom: 32px;">
            <h2>{{ $article['name'] }}</h2>
            <p style="color:#8b2a4a;">{{ $article['date'] }}</p>
            <img src="{{ asset($article['full_image']) }}"
                 alt="{{ $article['name'] }}"
                 style="max-width: 100%; border-radius: 8px;">
        </div>
    @endforeach
@endsection