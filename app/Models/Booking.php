<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'room_id',
        'customer_name',
        'participants',
        'booking_date',
        'start_time',
        'end_time',
        'total_price',
        'cancellation_penalty',
        'status',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'participants' => 'integer',
        'total_price' => 'integer',
        'cancellation_penalty' => 'integer',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
