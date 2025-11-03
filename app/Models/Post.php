<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = ['title', 'body', 'author']; // Fields that can be mass-assigned

    // Optional: Define relationships if needed later (e.g., with User or Category)
    // public function user()
    // {
    //     return $this->belongsTo(User::class);
    // }
}