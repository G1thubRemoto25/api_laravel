<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Movie extends Model
{ 
    
    protected $fillable = [
    'title',
    'description',
    'genre',
    'poster',
    'trailer',
    'year'
];
public function favorites()
{
    return $this->hasMany(Favorite::class);
}
public function reviews()
{
    return $this->hasMany(Review::class);
}

public function movieLists()
{
    return $this->belongsToMany(MovieList::class, 'movie_list_movie')->withTimestamps();
}
}

