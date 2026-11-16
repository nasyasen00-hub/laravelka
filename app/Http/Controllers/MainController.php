<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;

class MainController extends Controller
{
    private function loadArticles(): array
    {
        $path = public_path('articles.json');

        if (! File::exists($path)) {
            return [];
        }

        return json_decode(File::get($path), true) ?? [];
    }

    public function index()
    {
        return view('home', ['articles' => $this->loadArticles()]);
    }

    public function gallery()
    {
        return view('gallery', ['articles' => $this->loadArticles()]);
    }
}