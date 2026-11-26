<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;

class MainController extends Controller
{
    # вспомогательный метод для загрузки статей из JSON
    private function loadArticles(): array
    {
        # путь к файлу articles.json в папке public
        $path = public_path('articles.json');

        if (! File::exists($path)) {
            return [];
        }

        # читаем файл и декодируем JSON в ассоциативный массив
        return json_decode(File::get($path), true) ?? [];
    }

    # главная страница (список новостей из JSON)
    public function index()
    {
        return view('home', ['articles' => $this->loadArticles()]);
    }

    # страница галереи (полные картинки из JSON)
    public function gallery()
    {
        return view('gallery', ['articles' => $this->loadArticles()]);
    }
}