<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * One showing of a movie in a hall (called "session" in the original project).
 */
class Screening extends Model
{
    use HasFactory;

    /** Premium seats cost 20% more than the base price. */
    public const PREMIUM_MULTIPLIER = 1.20;

    public const MAX_SEATS_PER_BOOKING = 10;

    protected $fillable = ['movie_id', 'hall_id', 'starts_at', 'price'];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'price' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        // Every new screening gets its seat map straight away.
        static::created(fn (Screening $screening) => $screening->generateSeats());
    }

    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }

    public function hall(): BelongsTo
    {
        return $this->belongsTo(Hall::class);
    }

    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('starts_at', '>', now());
    }

    public function isUpcoming(): bool
    {
        return $this->starts_at->isFuture();
    }

    public function basePrice(): float
    {
        return (float) $this->price;
    }

    public function premiumPrice(): float
    {
        return round($this->basePrice() * self::PREMIUM_MULTIPLIER, 2);
    }

    public function priceFor(string $seatType): float
    {
        return $seatType === 'premium' ? $this->premiumPrice() : $this->basePrice();
    }

    /** (Re)build the seat grid from the hall's dimensions. */
    public function generateSeats(): void
    {
        $this->seats()->delete();

        $hall = $this->hall()->first();
        $rows = [];

        for ($r = 1; $r <= $hall->total_rows; $r++) {
            for ($c = 1; $c <= $hall->seats_per_row; $c++) {
                $rows[] = [
                    'screening_id' => $this->id,
                    'row_number' => $r,
                    'seat_number' => $c,
                    'type' => $r <= Hall::PREMIUM_ROWS ? 'premium' : 'standard',
                    'status' => 'available',
                ];
            }
        }

        foreach (array_chunk($rows, 200) as $chunk) {
            Seat::insert($chunk);
        }
    }

    public function hasBookedSeats(): bool
    {
        return $this->seats()->where('status', 'booked')->exists();
    }
}
