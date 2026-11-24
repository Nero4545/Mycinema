<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Mail\TicketMail;
use App\Models\Booking;
use App\Models\Screening;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;
use Throwable;

class BookingController extends Controller
{
    public function __construct(private BookingService $bookings)
    {
    }

    /** Seat-selection page. */
    public function create(Screening $screening): View
    {
        abort_unless($screening->isUpcoming(), 404, 'This screening is no longer available.');

        $screening->load('movie', 'hall');

        if (! $screening->seats()->exists()) {
            $screening->generateSeats();
        }

        $seats = $screening->seats()
            ->orderBy('row_number')->orderBy('seat_number')
            ->get(['id', 'row_number', 'seat_number', 'type', 'status']);

        return view('bookings.create', compact('screening', 'seats'));
    }

    public function store(StoreBookingRequest $request, Screening $screening): RedirectResponse
    {
        $data = $request->validated();
        $user = $request->user();

        // One transaction: if the seats are gone, the new account is not created either.
        [$booking, $newUser] = DB::transaction(function () use ($data, $user, $screening) {
            $newUser = null;

            // Guest chose "Create account".
            if (! $user && $data['booking_type'] === 'register') {
                $newUser = User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => $data['password'],
                ]);
            }

            $owner = $user ?? $newUser;

            $booking = $this->bookings->book(
                $screening,
                $data['seat_ids'],
                $data['name'],
                $owner?->email ?? $data['email'],
                $owner,
            );

            return [$booking, $newUser];
        });

        if ($newUser) {
            Auth::login($newUser);
            $request->session()->regenerate();
        }

        try {
            Mail::to($booking->email, $booking->name)->send(new TicketMail($booking));
        } catch (Throwable $e) {
            // The booking is saved even if the e-mail provider is down.
            Log::error('Ticket e-mail failed', ['booking' => $booking->id, 'error' => $e->getMessage()]);
        }

        // Signed URL: guests can see their confirmation, nobody can guess other bookings.
        return redirect()->to(URL::signedRoute('bookings.confirmed', $booking));
    }

    public function confirmed(Booking $booking): View
    {
        $booking->load('screening.movie', 'screening.hall');

        return view('bookings.confirmed', compact('booking'));
    }
}
