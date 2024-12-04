<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Post;
use App\Models\Comment;
use App\Models\Like;


/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    { 
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Define the posts that should belong to the user.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function withPosts(int $count = 5)
    {
        return $this->has(Post::factory()->count($count), 'posts');  // Associate posts with the user
    }

    /**
     * Define the comments that should belong to the user.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function withComments(int $count = 5)
    {
        return $this->has(Comment::factory()->count($count), 'comments');  // Associate comments with the user
    }

    /**
     * Define the likes that should belong to the user.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function withLikes(int $count = 5)
    {
        return $this->afterCreating(function (\App\Models\User $user) use ($count) {
            
            return $this->afterCreating(function (\App\Models\Posts $post) use ($count) {
                // Create likes for random posts or comments
                for ($i = 0; $i < $count; $i++) {
                    $likeable = $this->faker->randomElement([Post::class, Comment::class]);
                    
                    Like::factory()->create([
                        'user_id' => $user->id,
                        'likeable_id' => $likeable::inRandomOrder()->first()->id,
                        'likeable_type' => $likeable,
                    ]);
                }
            });
        });
    }

}
