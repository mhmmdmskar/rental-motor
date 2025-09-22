<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Motor extends Model
{
    protected $fillable = [
    'owner_id','brand','type_cc','plate_number','status','photo','base_price'
];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function rentalRates()
    {
        return $this->hasOne(RentalRate::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}