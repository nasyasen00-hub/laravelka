<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ArticleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(6),
            'content' => $this->faker->paragraphs(3, true),
            'preview_image' => $this->faker->randomElement(['preview.jpg', 'preview_2.jpg']),
            'full_image'    => $this->faker->randomElement(['full.jpeg', 'full_2.jpeg']),
        ];
    }
}