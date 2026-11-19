<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // GET /signin — отдаёт страницу с формой
    public function create()
    {
        return view('auth.signin');
    }

    // POST /signin — валидирует и возвращает JSON
    public function registration(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:50'],
            'email' => ['required', 'email', 'max:100'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        return response()->json([
            'status' => 'ok',
            'message' => 'Пользователь успешно зарегистрирован',
            'data' => $validated,
        ]);
    }
}