<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(): View
    {
        $bookings = Booking::with('screening.movie', 'user')->latest()->paginate(50);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function destroy(Booking $booking, BookingService $service): RedirectResponse
    {
        if (! $booking->isCancelled()) {
            $service->cancel($booking);
        }

        return back()->with('status', "Booking #{$booking->id} cancelled.");
    }
}
