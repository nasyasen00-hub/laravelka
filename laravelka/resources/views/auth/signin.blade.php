@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
    <h1>Регистрация</h1>

    {{-- Вывод ошибок валидации --}}
    @if ($errors->any())
        <div style="color: red; margin-bottom: 16px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('signin.post') }}" method="POST">
        @csrf

        <p>
            <label>Имя:<br>
                <input type="text" name="name" value="{{ old('name') }}" required>
            </label>
        </p>

        <p>
            <label>Email:<br>
                <input type="email" name="email" value="{{ old('email') }}" required>
            </label>
        </p>

        <p>
            <label>Пароль:<br>
                <input type="password" name="password" required>
            </label>
        </p>

        <button type="submit">Зарегистрироваться</button>
    </form>
@endsection