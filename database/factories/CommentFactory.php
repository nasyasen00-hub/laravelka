<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'article_id' => Article::inRandomOrder()->first()?->id ?? Article::factory(),
            'user_id' => User::inRandomOrder()->first()?->id,
            'text' => $this->faker->paragraph(2),
            'is_approved' => true,
        ];
    }
}