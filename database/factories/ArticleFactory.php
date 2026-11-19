<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ArticleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(6), // Случайное предложение из 6 слов
            'content' => $this->faker->paragraphs(3, true), // 3 абзаца текста
            // Используем картинки-заглушки из интернета (или локальные)
            'preview_image' => 'preview_' . rand(1, 2) . '.jpg',
            'full_image' => 'full_' . rand(1, 2) . '.jpeg',
        ];
    }
}