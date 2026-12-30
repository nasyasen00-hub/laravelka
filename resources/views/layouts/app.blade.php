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
            <a href="{{ route('articles.index') }}">Статьи</a>

            @can('is-moderator')
                <a href="{{ route('comments.moderation') }}">Модерация</a>
            @endcan

            @auth
                @php($notifications = auth()->user()->unreadNotifications)
                <details class="notifications">
                    <summary>Уведомления ({{ $notifications->count() }})</summary>
                    <div class="notifications-list">
                        @forelse ($notifications as $notification)
                            <a href="{{ route('notifications.open', $notification->id) }}">{{ $notification->data['title'] }}</a>
                        @empty
                            <p>Новых уведомлений нет</p>
                        @endforelse
                    </div>
                </details>
                <span style="color: #ffe3ee;">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" style="background:none; border:none; color:#ffe3ee; cursor:pointer; font-size:17px;">Выйти</button>
                </form>
            @else
                <a href="{{ route('login') }}">Вход</a>
                <a href="{{ route('register') }}">Регистрация</a>
            @endauth
        </nav>
    </header>

    <div id="app"></div>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>Новикова Анастасия Станиславовна, группа 251-321</p>
        <p>&copy; {{ date('Y') }} {{ config('app.name') }}</p>
    </footer>
</body>
</html>