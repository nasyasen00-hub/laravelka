<?php

namespace App\Http\Controllers;

use App\Events\NewArticleEvent;
use App\Jobs\VeryLongJob;
use App\Models\Article;
use App\Models\User;
use App\Notifications\NewArticleNotification;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;

class ArticleController extends Controller
{
    # список с пагинацией
    public function index(Request $request)
    {
        $page = Paginator::resolveCurrentPage();

        # по 5 статей на страницу, сортировка от новых к старым; каждую страницу кэшируем на 10 минут
        $articles = Cache::remember("articles_page_{$page}", now()->addMinutes(10), function () {
            return Article::latest()->paginate(Article::PER_PAGE);
        });

        # в кэше лежит адрес, с которого страницу открыли первый раз, поэтому ставим текущий
        $articles->withPath($request->url());

        return view('articles.index', compact('articles'));
    }

    # форма создания
    public function create()
    {
        Gate::authorize('create', Article::class);

        return view('articles.create');
    }

    # сохранение новой статьи
    public function store(Request $request)
    {
        Gate::authorize('create', Article::class);

        $validated = $request->validate([
            'title'         => ['required', 'string', 'min:3', 'max:255'],
            'content'       => ['required', 'string', 'min:10'],
            'preview_image' => ['required', 'string', 'max:255'],
            'full_image'    => ['required', 'string', 'max:255'],
        ]);

        $article = Article::create($validated);

        # список статей изменился, удаляем его из кэша
        Article::forgetIndexCache();

        # письмо модератору отправит очередь
        VeryLongJob::dispatch($article);

        # пуш-уведомление всем, кто сейчас на сайте
        NewArticleEvent::dispatch($article);

        # уведомление читателям, кроме текущего пользователя
        Notification::send(
            User::readers()->where('id', '!=', $request->user()->id)->get(),
            new NewArticleNotification($article)
        );

        return redirect()
            ->route('articles.index')
            ->with('success', 'Статья успешно создана!');
    }

    # просмотр одной статьи
    public function show(Article $article)
    {
        # статью вместе с одобренными комментариями храним в кэше, пока её не изменят
        $article = Cache::rememberForever("article_{$article->id}", function () use ($article) {
            return $article->load([
                'comments' => fn ($query) => $query->where('is_approved', true),
                'comments.user:id,name',
            ]);
        });

        return view('articles.show', compact('article'));
    }

    # форма редактирования
    public function edit(Article $article)
    {
        Gate::authorize('update', $article);

        return view('articles.edit', compact('article'));
    }

    # обновление статьи
    public function update(Request $request, Article $article)
    {
        Gate::authorize('update', $article);
        
        $validated = $request->validate([
            'title'         => ['required', 'string', 'min:3', 'max:255'],
            'content'       => ['required', 'string', 'min:10'],
            'preview_image' => ['required', 'string', 'max:255'],
            'full_image'    => ['required', 'string', 'max:255'],
        ]);

        $article->update($validated);

        Cache::flush();

        return redirect()
            ->route('articles.index')
            ->with('success', 'Статья обновлена!');
    }

    # удаление статьи
    public function destroy(Article $article)
    {
        Gate::authorize('delete', $article);

        $article->delete();

        Cache::flush();

        return redirect()
            ->route('articles.index')
            ->with('success', 'Статья удалена!');
    }
}