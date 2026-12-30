<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\User;

class ArticlePolicy
{
    // Просматривать список статей может любой авторизованный пользователь
    public function viewAny(User $user): bool
    {
        return true;
    }

    // Просматривать отдельную статью может любой авторизованный
    public function view(User $user, Article $article): bool
    {
        return true;
    }

    // Создавать статьи может только модератор
    public function create(User $user): bool
    {
        return $user->role?->name === 'moderator';
    }

    // Обновлять — только модератор
    public function update(User $user, Article $article): bool
    {
        return $user->role?->name === 'moderator';
    }

    // Удалять — только модератор
    public function delete(User $user, Article $article): bool
    {
        return $user->role?->name === 'moderator';
    }
}