<?php

namespace Tests\Feature;

use App\Mail\TicketMail;
use App\Models\Booking;
use App\Models\Screening;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    private function seatIds(Screening $screening, int $row, int $count): array
    {
        return $screening->seats()->where('row_number', $row)->orderBy('seat_number')->limit($count)->pluck('id')->all();
    }

    public function test_guest_can_book_seats_and_gets_an_email(): void
    {
        Mail::fake();
        $screening = Screening::factory()->create(['price' => 10]);
        $ids = array_merge($this->seatIds($screening, 1, 1), $this->seatIds($screening, 3, 2)); // 1 premium + 2 standard

        $response = $this->post(route('bookings.store', $screening), [
            'seat_ids' => implode(',', $ids),
            'name' => 'Mari Maasikas',
            'email' => 'mari@example.com',
            'booking_type' => 'guest',
        ]);

        $booking = Booking::firstOrFail();
        $response->assertRedirect();
        $this->assertStringContainsString('/bookings/'.$booking->id.'/confirmed', $response->headers->get('Location'));

        $this->assertSame('32.00', $booking->total_price); // 12 + 10 + 10
        $this->assertSame(3, $booking->ticketCount());
        $this->assertNull($booking->user_id);
        $this->assertSame(3, $screening->seats()->where('status', 'booked')->count());

        Mail::assertSent(TicketMail::class, fn ($mail) => $mail->hasTo('mari@example.com'));

        $this->get($response->headers->get('Location'))->assertOk()->assertSee('Booking Confirmed!');
    }

    public function test_confirmation_page_requires_a_valid_signature(): void
    {
        Mail::fake();
        $screening = Screening::factory()->create();
        $this->post(route('bookings.store', $screening), [
            'seat_ids' => implode(',', $this->seatIds($screening, 3, 1)),
            'name' => 'X', 'email' => 'x@example.com', 'booking_type' => 'guest',
        ]);

        $this->get('/bookings/'.Booking::first()->id.'/confirmed')->assertForbidden();
    }

    public function test_already_taken_seat_cannot_be_booked_twice(): void
    {
        Mail::fake();
        $screening = Screening::factory()->create();
        $ids = $this->seatIds($screening, 3, 2);
        $payload = ['seat_ids' => implode(',', $ids), 'name' => 'A', 'email' => 'a@example.com', 'booking_type' => 'guest'];

        $this->post(route('bookings.store', $screening), $payload)->assertRedirect();
        $this->post(route('bookings.store', $screening), $payload)->assertSessionHasErrors('seat_ids');

        $this->assertSame(1, Booking::count());
    }

    public function test_seats_from_another_screening_are_rejected(): void
    {
        $screening = Screening::factory()->create();
        $other = Screening::factory()->create();

        $this->post(route('bookings.store', $screening), [
            'seat_ids' => implode(',', $this->seatIds($other, 3, 1)),
            'name' => 'A', 'email' => 'a@example.com', 'booking_type' => 'guest',
        ])->assertSessionHasErrors('seat_ids');

        $this->assertSame(0, Booking::count());
    }

    public function test_more_than_ten_seats_is_rejected(): void
    {
        $screening = Screening::factory()->create();

        $this->post(route('bookings.store', $screening), [
            'seat_ids' => implode(',', $screening->seats()->where('row_number', '>=', 3)->limit(11)->pluck('id')->all()),
            'name' => 'A', 'email' => 'a@example.com', 'booking_type' => 'guest',
        ])->assertSessionHasErrors('seat_ids');
    }

    public function test_guest_can_create_an_account_while_booking(): void
    {
        Mail::fake();
        $screening = Screening::factory()->create();

        $this->post(route('bookings.store', $screening), [
            'seat_ids' => implode(',', $this->seatIds($screening, 3, 1)),
            'name' => 'Jaan', 'email' => 'jaan@example.com',
            'booking_type' => 'register', 'password' => 'secret123',
        ])->assertRedirect();

        $user = User::where('email', 'jaan@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertSame($user->id, Booking::first()->user_id);
    }

    public function test_failed_booking_does_not_create_the_account(): void
    {
        Mail::fake();
        $screening = Screening::factory()->create();
        $ids = $this->seatIds($screening, 3, 1);
        $this->post(route('bookings.store', $screening), [
            'seat_ids' => implode(',', $ids), 'name' => 'A', 'email' => 'a@example.com', 'booking_type' => 'guest',
        ]);

        $this->post(route('bookings.store', $screening), [
            'seat_ids' => implode(',', $ids), 'name' => 'B', 'email' => 'b@example.com',
            'booking_type' => 'register', 'password' => 'secret123',
        ])->assertSessionHasErrors('seat_ids');

        $this->assertDatabaseMissing('users', ['email' => 'b@example.com']);
        $this->assertGuest();
    }
}
