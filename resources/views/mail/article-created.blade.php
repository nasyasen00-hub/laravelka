<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
</head>
<body style="font-family: Georgia, serif; color: #3a1f28;">
    <h2 style="color: #6b1f38;">На сайте новая статья</h2>
    <h3>{{ $article->title }}</h3>
    <p>{{ \Illuminate\Support\Str::limit($article->content, 300) }}</p>
    <p>Добавлена: {{ $article->created_at->format('d.m.Y H:i') }}</p>
    <p><a href="{{ route('articles.show', $article) }}" style="color: #6b1f38;">Открыть статью</a></p>
</body>
</html>
