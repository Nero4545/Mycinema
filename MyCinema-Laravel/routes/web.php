<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\MovieController;
use Illuminate\Support\Facades\Route;

// ── Public ───────────────────────────────────────────────
Route::get('/', [MovieController::class, 'index'])->name('home');
Route::get('/movies/{movie}', [MovieController::class, 'show'])->name('movies.show');

Route::get('/screenings/{screening}/book', [BookingController::class, 'create'])->name('bookings.create');
Route::post('/screenings/{screening}/book', [BookingController::class, 'store'])
    ->middleware('throttle:20,1')
    ->name('bookings.store');
Route::get('/bookings/{booking}/confirmed', [BookingController::class, 'confirmed'])
    ->middleware('signed')
    ->name('bookings.confirmed');
