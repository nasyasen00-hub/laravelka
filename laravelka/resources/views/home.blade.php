@extends('layouts.app')

@section('title', 'Главная')

@section('content')
    <h1>Новости</h1>

    @if (empty($articles))
        <p>Пока нет данных. Положите <code>articles.json</code> в папку <code>public/</code>.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Дата</th>
                    <th>Превью</th>
                    <th>Заголовок</th>
                    <th>Краткое описание</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($articles as $article)
                    <tr>
                        <td>{{ $article['date'] }}</td>
                        <td>
                            <a href="{{ route('gallery') }}">
                                <img src="{{ asset($article['preview_image']) }}"
                                     alt="{{ $article['name'] }}"
                                     width="120">
                            </a>
                        </td>
                        <td>{{ $article['name'] }}</td>
                        <td>{{ $article['shortDesc'] ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection