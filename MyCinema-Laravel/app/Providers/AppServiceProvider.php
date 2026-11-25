<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // A customer may cancel their own booking until the screening starts.
        Gate::define('cancel-booking', fn (User $user, Booking $booking) => $user->id === $booking->user_id
            && ! $booking->isCancelled()
            && $booking->screening->isUpcoming());
    }
}
