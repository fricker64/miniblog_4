<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Like extends Model
{

    use HasFactory;

    // A like belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Polymorphic relationship to the likeable model (either Post or Comment)
    public function likeable()
    {
        return $this->morphTo();
    }
}
