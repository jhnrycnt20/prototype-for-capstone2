<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
    use HasFactory;

    protected $fillable = ['booking_id', 'title', 'description', 'reported_by', 'status', 'date_reported'];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
