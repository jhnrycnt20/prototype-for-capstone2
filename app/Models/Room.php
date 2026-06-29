<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = ['room_number', 'room_type', 'capacity', 'price', 'status', 'description', 'image_path'];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
