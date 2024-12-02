<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create 10 users with their posts, comments, and likes
        User::factory(10)  // use UserFactory to generate fake data
            ->withPosts(3)  // 3 posts per user
            ->withComments(2)  // 2 comments per user
            ->withLikes(5)  // 5 likes per user
            ->create();  // Create the records in the database
    }
}
