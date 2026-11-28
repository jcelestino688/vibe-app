<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'name', 'email', 'description', 'timezone', 'scheduled_at', 'meet_link', 'calendar_event_id',
    ];

    protected $casts = ['scheduled_at' => 'datetime'];
}
