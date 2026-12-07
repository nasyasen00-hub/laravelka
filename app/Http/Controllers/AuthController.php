<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    # показать форму регистрации
    public function showRegister()
    {
        return view('auth.register');
    }

    # сохранить нового пользователя
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'min:2', 'max:50'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $readerRole = \App\Models\Role::where('name', 'reader')->first();

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role_id'  => $readerRole?->id,
        ]);

        return redirect()->route('login')->with('success', 'Регистрация успешна! Теперь войдите.');
    }

    # показать форму входа
    public function showLogin()
    {
        return view('auth.login');
    }

    # выполнить вход
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => 'Неверный email или пароль.',
            ]);
        }

        $request->session()->regenerate();

        # перенаправляем на главную (обход посредника auth)
        return redirect()->route('home')->with('success', 'Вы вошли в систему!');
    }

    # выход
    public function logout(Request $request)
    {
        # удаляем все токены пользователя (на всякий случай)
        $request->user()->tokens()->delete();

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Вы вышли из системы.');
    }
}