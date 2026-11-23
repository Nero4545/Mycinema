<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * One order: a customer + a screening + one or more seats.
 */
class Booking extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'screening_id', 'name', 'email', 'seat_list', 'total_price', 'status'];

    protected function casts(): array
    {
        return [
            'seat_list' => 'array',
            'total_price' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function screening(): BelongsTo
    {
        return $this->belongsTo(Screening::class);
    }

    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class)->orderBy('row_number')->orderBy('seat_number');
    }

    public function ticketCount(): int
    {
        return count($this->seat_list ?? []);
    }

    /** @return list<string> e.g. ["Row 1, Seat 4 ★", "Row 5, Seat 2"] */
    public function seatLabels(): array
    {
        return array_map(
            fn (array $s) => "Row {$s['row']}, Seat {$s['seat']}".($s['type'] === 'premium' ? ' ★' : ''),
            $this->seat_list ?? []
        );
    }

    public function scopeConfirmed(Builder $query): Builder
    {
        return $query->where('status', 'confirmed');
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }
}
