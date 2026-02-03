<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReservationExtend extends Model
{
    protected $fillable = [
        'reservation_id',
        'old_check_out',
        'new_check_out',
        'extra_nights',
        'extra_price',
    ];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }
}
