<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Screening;
use App\Models\Seat;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingService
{
    /**
     * Reserve the given seats for a screening.
     *
     * Runs in a transaction. Seats are flipped to "booked" with a conditional
     * UPDATE (… WHERE status = 'available'), so two people clicking "Book" on
     * the same seat at the same moment can never both succeed — on any database.
     *
     * @param  list<int>  $seatIds
     *
     * @throws ValidationException when a seat is missing or already taken
     */
    public function book(Screening $screening, array $seatIds, string $name, string $email, ?User $user = null): Booking
    {
        $seatIds = array_values(array_unique(array_map('intval', $seatIds)));

        if (! $screening->isUpcoming()) {
            throw ValidationException::withMessages(['seat_ids' => 'This screening has already started.']);
        }

        return DB::transaction(function () use ($screening, $seatIds, $name, $email, $user) {
            $seats = Seat::where('screening_id', $screening->id)
                ->whereIn('id', $seatIds)
                ->lockForUpdate()
                ->orderBy('row_number')->orderBy('seat_number')
                ->get();

            if ($seats->count() !== count($seatIds)) {
                throw ValidationException::withMessages(['seat_ids' => 'One or more seats were not found.']);
            }

            $seatList = $seats->map(fn (Seat $s) => [
                'row' => $s->row_number,
                'seat' => $s->seat_number,
                'type' => $s->type,
                'price' => $screening->priceFor($s->type),
            ])->all();

            $booking = Booking::create([
                'user_id' => $user?->id,
                'screening_id' => $screening->id,
                'name' => $name,
                'email' => $email,
                'seat_list' => $seatList,
                'total_price' => array_sum(array_column($seatList, 'price')),
                'status' => 'confirmed',
            ]);

            $updated = Seat::whereIn('id', $seatIds)
                ->where('status', 'available')
                ->update(['status' => 'booked', 'booking_id' => $booking->id]);

            if ($updated !== count($seatIds)) {
                // Someone was faster — roll everything back.
                throw ValidationException::withMessages([
                    'seat_ids' => 'Sorry, one or more of the selected seats were just taken. Please choose again.',
                ]);
            }

            return $booking;
        });
    }

    /** Cancel a booking and release its seats. */
    public function cancel(Booking $booking): void
    {
        DB::transaction(function () use ($booking) {
            Seat::where('booking_id', $booking->id)->update(['status' => 'available', 'booking_id' => null]);
            $booking->update(['status' => 'cancelled']);
        });
    }
}
