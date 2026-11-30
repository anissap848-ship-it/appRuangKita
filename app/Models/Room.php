<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
   protected $fillable = [
    'name',
    'capacity',
    'facilities',
    'price_per_hour',
    'description',
    'image',
];

    protected $casts = [
        'facilities' => 'array',
        'capacity' => 'integer',
        'price_per_hour' => 'integer',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
