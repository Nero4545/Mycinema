<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Screening;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MyBookingsTest extends TestCase
{
    use RefreshDatabase;

    private function seatIds(Screening $screening, int $row, int $count): array
    {
        return $screening->seats()->where('row_number', $row)->orderBy('seat_number')->limit($count)->pluck('id')->all();
    }

    public function test_logged_in_user_sees_and_cancels_own_booking(): void
    {
        Mail::fake();
        $user = User::factory()->create();
        $screening = Screening::factory()->create();

        $this->actingAs($user)->post(route('bookings.store', $screening), [
            'seat_ids' => implode(',', $this->seatIds($screening, 3, 2)),
            'name' => $user->name,
        ])->assertRedirect();

        $booking = Booking::firstOrFail();
        $this->get(route('my-bookings'))->assertOk()->assertSee($screening->movie->title);

        $this->patch(route('my-bookings.cancel', $booking))->assertRedirect();

        $this->assertTrue($booking->fresh()->isCancelled());
        $this->assertSame(0, $screening->seats()->where('status', 'booked')->count());
    }

    public function test_user_cannot_cancel_someone_elses_booking(): void
    {
        Mail::fake();
        [$owner, $intruder] = User::factory()->count(2)->create();
        $screening = Screening::factory()->create();

        $this->actingAs($owner)->post(route('bookings.store', $screening), [
            'seat_ids' => implode(',', $this->seatIds($screening, 3, 1)), 'name' => 'Owner',
        ]);

        $this->actingAs($intruder)->patch(route('my-bookings.cancel', Booking::first()))->assertForbidden();
    }

    public function test_my_bookings_requires_login(): void
    {
        $this->get(route('my-bookings'))->assertRedirect(route('login'));
    }
}
