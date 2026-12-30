<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        \App\Models\Article::class => \App\Policies\ArticlePolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        Gate::define('is-moderator', function (User $user) {
            return $user->role?->name === 'moderator';
        });

        # редактировать и удалять комментарий может его автор (модератору всё разрешает Gate::before)
        Gate::define('update-comment', function (User $user, Comment $comment) {
            return $user->id === $comment->user_id;
        });

        Gate::define('delete-comment', function (User $user, Comment $comment) {
            return $user->id === $comment->user_id;
        });

        Gate::before(function (User $user, $ability) {
            if ($user->role?->name === 'moderator') {
                return true;
            }
            return null; 
        });
    }
}