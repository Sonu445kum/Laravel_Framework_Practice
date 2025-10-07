<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Post;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 5 random users create karenge
        User::factory(5)->create();

        // Ek specific test user bhi create karenge
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // 30 posts create karenge, har post ka user_id randomly assign hoga
        Post::factory(30)->create();
    }
}
