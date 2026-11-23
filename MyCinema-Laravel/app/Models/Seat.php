<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Seat extends Model
{
    public $timestamps = false;

    protected $fillable = ['screening_id', 'row_number', 'seat_number', 'type', 'status', 'booking_id'];

    public function screening(): BelongsTo
    {
        return $this->belongsTo(Screening::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function isPremium(): bool
    {
        return $this->type === 'premium';
    }

    public function label(): string
    {
        return "Row {$this->row_number}, Seat {$this->seat_number}".($this->isPremium() ? ' ★' : '');
    }
}
