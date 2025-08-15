<?php

namespace Database\Factories;

use App\Models\User;  
use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;

class ArticleFactory extends Factory
{
    protected $model = Article::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->paragraph,
            'price' => $this->faker->randomFloat(2, 10, 500),
            'status' => $this->faker->boolean,
            'user_id' => User::factory(),  // Crea un usuario automáticamente
        ];
    }
}