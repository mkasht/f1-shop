<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    protected $fillable = [
        'title', 'description', 'poster', 'duration', 'year', 'rating', 'trailer_url'
    ];

    public function genres()
    {
        return $this->belongsToMany(Genre::class, 'movie_genre');
    }

    public function sessions()
    {
        return $this->hasMany(Session::class);
    }
}