<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Forum;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'title' => $this->faker->sentence(),  // Random sentence for the post title
            'body' => $this->faker->paragraph(),  // Random paragraph for the post body
            'user_id' => User::factory(), // Associate with a new user
            'forum_id' => Forum::factory(), // Adjust to your forum IDs
            'photo_path' => $this->faker->imageUrl(600, 400, 'technology', true, 'Fake Post Photo'), // Generates a random image URL
        ];
    }
}
