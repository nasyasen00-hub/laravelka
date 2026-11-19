<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    // Метод для отображения списка статей
    public function index()
    {
        $articles = Article::latest()->get(); // Получаем все статьи, сортируем по дате создания
        return view('articles.index', ['articles' => $articles]);
    }

    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }
}