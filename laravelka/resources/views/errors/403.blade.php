@extends('layouts.app')

@section('title', 'Доступ запрещён')

@section('content')
    <h1>403 — Доступ запрещён</h1>
    <p>У вас недостаточно прав для выполнения этого действия.</p>
    <a href="{{ route('home') }}">← Вернуться на главную</a>
@endsection