<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Post;
use App\Models\User;

class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition(): array
    {
        return [
            'user_id' => User::inRandomOrder()->first()->id, // random existing user
            'title' => $this->faker->sentence,
            'body' => $this->faker->paragraphs(3, true),
            'image' => 'https://picsum.photos/seed/' . $this->faker->unique()->numberBetween(1,1000) . '/600/400',
        ];
    }
}
