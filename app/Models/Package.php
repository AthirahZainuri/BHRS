<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable = [
        'package_name',
        'package_type',
        'price',
        'price_weekend',
        'price_weekdays',
        'pax',
        'discount',
        'discount_price',
        'valid_until',
        'notes',
        'product_description_json',
    ];

    protected $casts = [
        'product_description_json' => 'array',
    ];

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'package_id');
    }
} 