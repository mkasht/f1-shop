<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Session extends Model
{
    protected $fillable = ['movie_id', 'hall_id', 'start_time', 'price'];

    protected $casts = [
        'start_time' => 'datetime',
    ];

    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }

    public function hall()
    {
        return $this->belongsTo(Hall::class);
    }

    // ДОБАВЬ ЭТОТ МЕТОД:
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}