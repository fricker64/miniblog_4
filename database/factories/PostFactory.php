<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Forum;

class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(),
            'body' => $this->faker->paragraph(),
            'user_id' => null, // Expect this to be passed in the seeder
            'forum_id' => Forum::inRandomOrder()->first()->id, // Use an existing forum
            'photo_path' => $this->faker->imageUrl(600, 400, 'technology', true, 'Fake Post Photo'),
        ];
    }
}
