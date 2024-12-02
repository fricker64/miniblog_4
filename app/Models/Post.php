<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{

    use HasFactory;

    // A post can have many comments
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Polymorphic relationship to likes
    public function likes()
    {
        return $this->morphMany(Like::class, 'likeable');
    }

    /**
     * Get all users who liked the post.
     */
    public function likedByUsers()
    {
        return $this->morphToMany(User::class, 'likeable', 'likes', 'likeable_id', 'user_id');
    }

}
