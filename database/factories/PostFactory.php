<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    // Model yang dibuat oleh factory ini.
    protected $model = Post::class;

    // Menyediakan nilai post acak untuk pengujian dan data contoh.
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'content' => $this->faker->paragraph(),
        ];
    }
}
