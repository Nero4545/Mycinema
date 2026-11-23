<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Movie extends Model
{
    use HasFactory;

    public const DEFAULT_POSTER = 'images/poster-placeholder.svg';

    protected $fillable = ['title', 'description', 'genre', 'duration', 'release_date', 'poster'];

    protected function casts(): array
    {
        return [
            'release_date' => 'date',
            'duration' => 'integer',
        ];
    }

    public function screenings(): HasMany
    {
        return $this->hasMany(Screening::class);
    }

    public function upcomingScreenings(): HasMany
    {
        return $this->screenings()->upcoming()->orderBy('starts_at');
    }

    /** Full URL of the poster image, or a placeholder. */
    protected function posterUrl(): Attribute
    {
        return Attribute::get(fn () => asset($this->poster ?: self::DEFAULT_POSTER));
    }

    /** "comedy, action" -> ['Comedy', 'Action'] */
    protected function genreList(): Attribute
    {
        return Attribute::get(fn () => collect(explode(',', (string) $this->genre))
            ->map(fn ($g) => ucfirst(trim($g)))
            ->filter()
            ->values()
            ->all());
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        return $term ? $query->where('title', 'like', '%'.$term.'%') : $query;
    }
}
