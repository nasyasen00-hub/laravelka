<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
</head>
<body style="font-family: Georgia, serif; color: #3a1f28;">
    <h2 style="color: #6b1f38;">Статистика сайта за {{ today()->format('d.m.Y') }}</h2>
    <p>Просмотров статей: <strong>{{ $views->sum('total') }}</strong></p>
    <p>Новых комментариев: <strong>{{ $commentsCount }}</strong></p>

    @if ($views->isNotEmpty())
        <table cellpadding="6" style="border-collapse: collapse;">
            <tr>
                <th align="left">Статья</th>
                <th align="left">Просмотры</th>
            </tr>
            @foreach ($views as $view)
                <tr>
                    <td><a href="{{ $view->url }}" style="color: #6b1f38;">{{ $view->url }}</a></td>
                    <td>{{ $view->total }}</td>
                </tr>
            @endforeach
        </table>
    @endif
</body>
</html>
