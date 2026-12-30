<?php

use App\Http\Controllers\API\ArticleController;
use App\Http\Controllers\API\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Все адреса начинаются с /api. Для закрытых маршрутов нужен заголовок
| Authorization: Bearer <token>, токен возвращает POST /api/login.
|
*/

# имена начинаются с api., чтобы не пересекаться с именами маршрутов из web.php
Route::name('api.')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/user', fn (Request $request) => $request->user())->name('user');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::apiResource('articles', ArticleController::class);
    });
});
