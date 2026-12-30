<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    # отметить уведомление прочитанным и открыть статью из него
    public function open(Request $request, string $id)
    {
        $notification = $request->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        $article = Article::find($notification->data['article_id']);

        if (! $article) {
            return redirect()
                ->route('articles.index')
                ->with('success', 'Эта статья уже удалена.');
        }

        return redirect()->route('articles.show', $article);
    }
}
