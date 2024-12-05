<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Post;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Comment>
 */
class CommentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'body' => $this->faker->sentence(),  // Random sentence for comment content
            'user_id' => User::inRandomOrder()->first()->id,  // Associate with a new user
            'post_id' => Post::inRandomOrder()->first()->id,  // Associate with a new post
        ];
    }
}
