<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MyBookingsController extends Controller
{
    public function index(Request $request): View
    {
        $bookings = $request->user()->bookings()
            ->with('screening.movie', 'screening.hall')
            ->join('screenings', 'screenings.id', '=', 'bookings.screening_id')
            ->orderByDesc('screenings.starts_at')
            ->select('bookings.*')
            ->get();

        $active = $bookings->reject->isCancelled();

        $stats = [
            'bookings' => $active->count(),
            'tickets' => $active->sum(fn (Booking $b) => $b->ticketCount()),
            'spent' => $active->sum('total_price'),
            'upcoming' => $active->filter(fn (Booking $b) => $b->screening->isUpcoming())->count(),
        ];

        return view('bookings.mine', compact('bookings', 'stats'));
    }

    public function cancel(Booking $booking, BookingService $service): RedirectResponse
    {
        Gate::authorize('cancel-booking', $booking);

        $service->cancel($booking);

        return back()->with('status', 'Booking cancelled — your seats have been released.');
    }
}
