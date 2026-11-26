<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('scripts')
</head>
<body>
    <header>
        <nav>
            <a href="{{ route('home') }}">{{ config('app.name') }}</a>
            <a href="{{ route('about') }}">О нас</a>
            <a href="{{ route('contacts') }}">Контакты</a>
            <a href="{{ route('gallery') }}">Галерея</a>
            <a href="{{ route('signin') }}">Регистрация</a>
            <a href="{{ route('articles.index') }}">Статьи</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>Новикова Анастасия Станиславовна, группа 251-321</p>
        <p>&copy; {{ date('Y') }} {{ config('app.name') }}</p>
    </footer>
</body>
</html>