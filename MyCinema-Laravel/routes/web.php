<?php

use App\Models\Movie;
use Illuminate\Support\Facades\Route;

// Part 1: no pages yet — this route just proves the database and models work.
// Open http://localhost:8000 to see the seeded movies with their upcoming screenings.
Route::get('/', function () {
    return Movie::withCount(['screenings as upcoming_screenings' => fn ($q) => $q->upcoming()])
        ->orderBy('title')
        ->get(['id', 'title', 'genre', 'duration']);
})->name('home');
