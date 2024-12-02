<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Post;
use App\Models\Comment;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Like>
 */
class LikeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Randomly choose Post or Comment for polymorphic relationship
        $likeable = $this->faker->randomElement([Post::class, Comment::class]);

        return [
            'user_id' => User::factory(),  // Associate with a new user
            'likeable_id' => $likeable::inRandomOrder()->first()->id, // Fetch a random post or comment ID
            'likeable_type' => $likeable, // Set the likeable type (Post or Comment)
        ];
    }
}
