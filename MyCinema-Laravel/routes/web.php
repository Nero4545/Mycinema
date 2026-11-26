<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\MyBookingsController;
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

// ── Auth ─────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/my-bookings', [MyBookingsController::class, 'index'])->name('my-bookings');
    Route::patch('/my-bookings/{booking}/cancel', [MyBookingsController::class, 'cancel'])->name('my-bookings.cancel');
});

// ── Admin ────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/schedule', [Admin\DashboardController::class, 'schedule'])->name('schedule');

    Route::resource('movies', Admin\MovieController::class)->except(['create', 'show']);
    Route::resource('screenings', Admin\ScreeningController::class)->except(['create', 'show']);

    Route::get('/bookings', [Admin\BookingController::class, 'index'])->name('bookings.index');
    Route::delete('/bookings/{booking}', [Admin\BookingController::class, 'destroy'])->name('bookings.destroy');
});
