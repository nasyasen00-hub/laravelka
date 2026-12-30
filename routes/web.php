<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\NotificationController;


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


Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::resource('articles', ArticleController::class)->except('show');

    # просмотр статьи вынесен отдельно, чтобы посредник считал только его
    Route::get('/articles/{article}', [ArticleController::class, 'show'])
        ->name('articles.show')
        ->middleware('log.article');

    Route::post('/articles/{article}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::get('/comments/{comment}/edit', [CommentController::class, 'edit'])->name('comments.edit');
    Route::put('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    # модерация комментариев (права проверяются в контроллере)
    Route::get('/comments/moderation', [CommentController::class, 'moderation'])->name('comments.moderation');
    Route::patch('/comments/{comment}/accept', [CommentController::class, 'accept'])->name('comments.accept');
    Route::delete('/comments/{comment}/reject', [CommentController::class, 'reject'])->name('comments.reject');

    Route::get('/notifications/{id}', [NotificationController::class, 'open'])->name('notifications.open');
});
