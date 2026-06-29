<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = ['booking_reference', 'guest_id', 'room_id', 'check_in_date', 'check_out_date', 'adults', 'children', 'total_amount', 'booking_status', 'payment_status', 'notes'];

    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function incidents()
    {
        return $this->hasMany(Incident::class);
    }
}
