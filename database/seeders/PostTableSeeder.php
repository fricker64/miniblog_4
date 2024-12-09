<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;
use App\Models\Forum;

class PostTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $forums = Forum::all();

        foreach ($users as $user) {
            // Assign each user between 1 and 5 posts, each linked to a random forum
            Post::factory(rand(1, 5))->create([
                'user_id' => $user->id,
            
            
                // each generated user only posts to one forum, not deep but fixable

                'forum_id' => $forums->random()->id, // Assign a random existing forum
            ]);
        }
    }
}
