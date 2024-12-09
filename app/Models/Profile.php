<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;
    
    // A user can have many posts
    public function user()
    {
        return $this->hasOne(User::class);
    }
}
