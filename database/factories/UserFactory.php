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
    protected static ?string $password = null;

    /**
     * Define the model's default state.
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
     * Define the posts that should belong to the user.
     */
    public function withPosts(int $count = 3): static
    {
        return $this->afterCreating(function ($user) use ($count) {
            Post::factory()->count($count)->create([
                'user_id' => $user->id,
            ]);
        });
    }


    /**
     * Define the comments that should belong to the user.
     */
    public function withComments(int $count = 5): static
    {
        return $this->has(Comment::factory()->count($count), 'comments');
    }

    /**
     * Define the likes that should belong to the user.
     */
    public function withLikes(int $count = 5): static
    {
        return $this->afterCreating(function ($user) use ($count) {
            for ($i = 0; $i < $count; $i++) {
                $likeable = fake()->randomElement([Post::class, Comment::class]);

                Like::factory()->create([
                    'user_id' => $user->id,
                    'likeable_id' => $likeable::inRandomOrder()->first()->id,
                    'likeable_type' => $likeable,
                ]);
            }
        });
    }
}
