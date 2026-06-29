<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = ['booking_id', 'room_charges', 'additional_charges', 'total_amount', 'payment_method', 'payment_status', 'receipt_number'];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
