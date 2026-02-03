<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'room_id',
        'guest_name',
        'phone',
        'email',
        'address',
        'city',
        'country',
        'birth_date',
        'gender',
        'document_type',
        'document_number',
        'check_in',
        'check_out',
        'check_in_time',
        'check_out_time',
        'guests',
        'nights',
        'status',
        'payment_status',
        'total_price',
        'special_requests',
        'booking_date'
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function extensions()
    {
        return $this->hasMany(ReservationExtend::class);
    }
}
