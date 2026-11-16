<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;

Route::get('/', [MainController::class, 'index'])->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contacts', function () {
    $contacts = [
        ['name' => 'Анжела Цупрун', 'phone' => '+7 (900) 111-22-33'],
        ['name' => 'Эвелина Варенова', 'phone' => '+7 (900) 444-55-66'],
        ['name' => 'Анастасия Новикова', 'phone' => '+7 (900) 777-88-99'],
    ];
    return view('contacts', ['contacts' => $contacts]);
})->name('contacts');

Route::get('/gallery', [MainController::class, 'gallery'])->name('gallery');