<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'event_date',
        'location',
        'ticket_price',
        'available_seats'
    ];
    public function bookings()
{
    return $this->hasMany(Booking::class);
}

}
