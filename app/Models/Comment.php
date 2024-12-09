<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = ['body', 'user_id', 'post_id'];

    // A comment belongs to a post
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // A comment belongs to a post
    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    
    // Polymorphic relationship to likes
    public function likes()
    {
        return $this->morphMany(Like::class, 'likeable');
    }

    /**
     * Get all users who liked the comment.
     */
    public function likedByUsers()
    {
        return $this->morphToMany(User::class, 'likeable', 'likes', 'likeable_id', 'user_id');
    }
}
