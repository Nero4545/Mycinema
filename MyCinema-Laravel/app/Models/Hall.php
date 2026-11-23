<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hall extends Model
{
    use HasFactory;

    /** Rows 1..PREMIUM_ROWS are premium seats. */
    public const PREMIUM_ROWS = 2;

    protected $fillable = ['name', 'total_rows', 'seats_per_row'];

    public function screenings(): HasMany
    {
        return $this->hasMany(Screening::class);
    }

    public function capacity(): int
    {
        return $this->total_rows * $this->seats_per_row;
    }
}
