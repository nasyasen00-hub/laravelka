<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate; 

class ArticleController extends Controller
{
    # список с пагинацией
    public function index()
    {
        # по 5 статей на страницу, сортировка от новых к старым
        $articles = Article::latest()->paginate(5);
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
        $validated = $request->validate([
            'title'         => ['required', 'string', 'min:3', 'max:255'],
            'content'       => ['required', 'string', 'min:10'],
            'preview_image' => ['required', 'string', 'max:255'],
            'full_image'    => ['required', 'string', 'max:255'],
        ]);

        Article::create($validated);

        return redirect()
            ->route('articles.index')
            ->with('success', 'Статья успешно создана!');
    }

    # просмотр одной статьи
    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }

    # форма редактирования
    public function edit(Article $article)
    {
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

        return redirect()
            ->route('articles.index')
            ->with('success', 'Статья обновлена!');
    }

    # удаление статьи
    public function destroy(Article $article)
    {
        Gate::authorize('delete', $article);

        $article->delete();

        return redirect()
            ->route('articles.index')
            ->with('success', 'Статья удалена!');
    }
}