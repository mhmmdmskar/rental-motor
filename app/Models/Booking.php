<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
    'motor_id', 'renter_id', 'start_date', 'end_date',
    'duration_type', 'price', 'status'
];

    public function renter()
    {
        return $this->belongsTo(User::class, 'renter_id');
    }

    public function motor()
    {
        return $this->belongsTo(Motor::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function revenueSharing()
    {
        return $this->hasOne(RevenueSharing::class);
    }
}