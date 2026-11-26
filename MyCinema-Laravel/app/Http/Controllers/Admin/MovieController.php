<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MovieRequest;
use App\Models\Movie;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MovieController extends Controller
{
    public function index(): View
    {
        return view('admin.movies.index', [
            'movies' => Movie::withCount('screenings')->latest('id')->get(),
            'editMovie' => null,
        ]);
    }

    public function edit(Movie $movie): View
    {
        return view('admin.movies.index', [
            'movies' => Movie::withCount('screenings')->latest('id')->get(),
            'editMovie' => $movie,
        ]);
    }

    public function store(MovieRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('poster');

        if ($request->hasFile('poster')) {
            $data['poster'] = $this->storePoster($request);
        }

        Movie::create($data);

        return redirect()->route('admin.movies.index')->with('status', 'Movie added.');
    }

    public function update(MovieRequest $request, Movie $movie): RedirectResponse
    {
        $data = $request->safe()->except('poster');

        if ($request->hasFile('poster')) {
            $this->deletePoster($movie);
            $data['poster'] = $this->storePoster($request);
        }

        $movie->update($data);

        return redirect()->route('admin.movies.index')->with('status', 'Movie updated.');
    }

    public function destroy(Movie $movie): RedirectResponse
    {
        $this->deletePoster($movie);
        $movie->delete(); // screenings, seats and bookings cascade

        return redirect()->route('admin.movies.index')->with('status', 'Movie deleted.');
    }

    /** Uploaded posters go to storage/app/public/posters (served via `php artisan storage:link`). */
    private function storePoster(MovieRequest $request): string
    {
        return 'storage/'.$request->file('poster')->store('posters', 'public');
    }

    private function deletePoster(Movie $movie): void
    {
        if ($movie->poster && Str::startsWith($movie->poster, 'storage/')) {
            Storage::disk('public')->delete(Str::after($movie->poster, 'storage/'));
        }
    }
}
