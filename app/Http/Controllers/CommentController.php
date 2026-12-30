<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    # создание комментария к статье
    public function store(Request $request, Article $article)
    {
        $validated = $request->validate([
            'text' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        $article->comments()->create([
            'text'    => $validated['text'],
            'user_id' => $request->user()->id,
        ]);

        return redirect()
            ->route('articles.show', $article)
            ->with('success', 'Комментарий отправлен и ожидает модерации.');
    }

    # форма редактирования
    public function edit(Comment $comment)
    {
        Gate::authorize('update-comment', $comment);

        return view('comments.edit', compact('comment'));
    }

    # обновление
    public function update(Request $request, Comment $comment)
    {
        Gate::authorize('update-comment', $comment);

        $validated = $request->validate([
            'text' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        $comment->text = $validated['text'];
        $message = 'Комментарий обновлён!';

        # изменённый читателем текст модератор проверяет заново
        if (Gate::denies('is-moderator')) {
            $comment->is_approved = false;
            $message = 'Комментарий обновлён и ожидает модерации.';
        }

        $comment->save();
        Cache::forget("article_{$comment->article_id}");

        return redirect()
            ->route('articles.show', $comment->article_id)
            ->with('success', $message);
    }

    # удаление
    public function destroy(Comment $comment)
    {
        Gate::authorize('delete-comment', $comment);

        $comment->delete();
        Cache::forget("article_{$comment->article_id}");

        return redirect()
            ->route('articles.show', $comment->article_id)
            ->with('success', 'Комментарий удалён!');
    }

    # список комментариев, которые ждут модерации
    public function moderation()
    {
        Gate::authorize('is-moderator');

        $comments = Comment::with(['article', 'user'])
            ->where('is_approved', false)
            ->oldest()
            ->get();

        return view('comments.moderation', compact('comments'));
    }

    # принять комментарий
    public function accept(Comment $comment)
    {
        Gate::authorize('is-moderator');

        $comment->update(['is_approved' => true]);
        Cache::forget("article_{$comment->article_id}");

        return redirect()
            ->route('comments.moderation')
            ->with('success', 'Комментарий опубликован.');
    }

    # отклонить комментарий (отклонённый комментарий удаляется)
    public function reject(Comment $comment)
    {
        Gate::authorize('is-moderator');

        $comment->delete();
        Cache::forget("article_{$comment->article_id}");

        return redirect()
            ->route('comments.moderation')
            ->with('success', 'Комментарий отклонён.');
    }
}
