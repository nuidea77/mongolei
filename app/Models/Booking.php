<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    public const STATUSES = ['new', 'contacted', 'confirmed', 'cancelled'];

    protected $fillable = ['tour_id', 'tour_name', 'name', 'email', 'phone', 'start_date', 'end_date', 'travellers', 'option', 'message', 'locale', 'status'];

    protected $casts = ['start_date' => 'date', 'end_date' => 'date'];

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }
}
