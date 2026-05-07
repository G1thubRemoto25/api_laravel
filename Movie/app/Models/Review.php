<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'user_id',
        'movie_id',
        'comment',
        'rating'
    ];

    // relación con usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // relación con película
    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }
}