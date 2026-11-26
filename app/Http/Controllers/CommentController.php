<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    # создание комментария к статье
    public function store(Request $request, Article $article)
    {
        $validated = $request->validate([
            'text' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        $article->comments()->create($validated);

        return redirect()
            ->route('articles.show', $article)
            ->with('success', 'Комментарий добавлен!');
    }

    # форма редактирования
    public function edit(Comment $comment)
    {
        return view('comments.edit', compact('comment'));
    }

    # обновление
    public function update(Request $request, Comment $comment)
    {
        $validated = $request->validate([
            'text' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        $comment->update($validated);

        return redirect()
            ->route('articles.show', $comment->article_id)
            ->with('success', 'Комментарий обновлён!');
    }

    # удаление
    public function destroy(Comment $comment)
    {
        $articleId = $comment->article_id;
        $comment->delete();

        return redirect()
            ->route('articles.show', $articleId)
            ->with('success', 'Комментарий удалён!');
    }
}