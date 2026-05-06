<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seat extends Model
{
    public $timestamps = false;
    
    protected $fillable = ['hall_id', 'row', 'number', 'is_vip'];

    public function hall()
    {
        return $this->belongsTo(Hall::class);
    }
}