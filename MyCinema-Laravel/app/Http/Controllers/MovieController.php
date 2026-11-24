<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MovieController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $movies = Movie::search($search)
            ->withCount(['screenings as upcoming_count' => fn (Builder $q) => $q->upcoming()])
            ->latest('id')
            ->get();

        $todayMovies = $search ? collect() : Movie::query()
            ->whereHas('screenings', fn (Builder $q) => $q
                ->whereBetween('starts_at', [now(), now()->endOfDay()]))
            ->withCount(['screenings as upcoming_count' => fn (Builder $q) => $q->upcoming()])
            ->orderBy('title')
            ->get();

        $genres = $movies->flatMap->genre_list->unique()->sort()->values();

        return view('movies.index', compact('movies', 'todayMovies', 'genres', 'search'));
    }

    public function show(Movie $movie): View
    {
        $screenings = $movie->upcomingScreenings()->with('hall')->get();

        return view('movies.show', compact('movie', 'screenings'));
    }
}
