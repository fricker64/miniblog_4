<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'dob',
        //'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    
    // A user can have many posts
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    // A user can have many posts
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    // A user can have many comments
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // A user can have many likes
    public function likes()
    {
        return $this->hasMany(Like::class);
    }
    
    public function hasLikedPosts(Post $post)
    {
        return $this->likes()->where('likeable_id', $post->id)->where('likeable_type', Post::class)->exists();
    }

    public function hasLikedComments(Comment $comment)
    {
        return $this->likes()->where('likeable_id', $comment->id)->where('likeable_type', Comment::class)->exists();
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    public function isGuest(): bool
    {
        return $this->role === 'guest';
    }
}
