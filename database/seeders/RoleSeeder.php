<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Создаём роли
        $moderatorRole = Role::create(['name' => 'moderator']);
        $readerRole = Role::create(['name' => 'reader']);

        // Создаём пользователя-модератора
        User::create([
            'name' => 'Модератор',
            'email' => 'moderator@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $moderatorRole->id,
        ]);
    }
}