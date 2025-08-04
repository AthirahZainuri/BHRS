<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'customer_id',
        'package_id',
        'event_date',
        'slot',
        'status',
        'event_start_time',
        'event_end_time',
        'number_of_guests',
        'notes',
        'google_event_id',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class, 'package_id');
    }
}
