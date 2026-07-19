<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    protected $fillable = [
        'event_id',
        'name',
        'email',
        'phone',
        'ticket_count'
    ];

    public function event(): BelongsTo{
        return $this->belongsTo(Event::class);
    }
}
