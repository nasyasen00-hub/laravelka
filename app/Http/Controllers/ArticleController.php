<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    // 1. Список с пагинацией
    public function index()
    {
        // По 5 статей на страницу, сортировка от новых к старым
        $articles = Article::latest()->paginate(5);
        return view('articles.index', compact('articles'));
    }

    // 2. Форма создания
    public function create()
    {
        return view('articles.create');
    }

    // 3. Сохранение новой статьи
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

    // 4. Просмотр одной статьи
    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }

    // 5. Форма редактирования
    public function edit(Article $article)
    {
        return view('articles.edit', compact('article'));
    }

    // 6. Обновление статьи
    public function update(Request $request, Article $article)
    {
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

    // 7. Удаление статьи
    public function destroy(Article $article)
    {
        $article->delete();

        return redirect()
            ->route('articles.index')
            ->with('success', 'Статья удалена!');
    }
}