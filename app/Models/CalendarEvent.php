<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CalendarEvent extends Model
{
    use HasFactory;

    // 1. Tell Laravel the exact table name in your database
    protected $table = 'calendar_events';

    // 2. Permit these columns to be filled via the API
    // This matches the mapping we agreed on!
    protected $fillable = [
        'user_id',
        'title',
        'event_date',
        'start_time',
        'end_time',
        'is_important'
    ];

    // 3. Ensure the boolean is treated correctly
    protected $casts = [
        'is_important' => 'boolean',
    ];
}
