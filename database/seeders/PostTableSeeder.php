<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\Forum;

class PostTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 20 posts and associate each with a random existing forum
        Post::factory(20)->create([
            'forum_id' => Forum::inRandomOrder()->first()->id, // Get a random existing forum
        ]);
    }
}

