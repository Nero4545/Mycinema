<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Hall;
use App\Models\Movie;
use App\Models\Screening;
use App\Services\BookingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class FoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_fills_the_database(): void
    {
        $this->seed();

        $this->assertSame(12, Movie::count());
        $this->assertSame(2, Hall::count());
        $this->assertGreaterThan(0, Screening::upcoming()->count());
        $this->assertSame(3, Booking::count());
    }

    public function test_new_screening_gets_its_seats(): void
    {
        $hall = Hall::factory()->create(['total_rows' => 4, 'seats_per_row' => 6]);
        $screening = Screening::factory()->for($hall)->create();

        $this->assertSame(24, $screening->seats()->count());
        $this->assertSame(12, $screening->seats()->where('type', 'premium')->count()); // rows 1–2
    }

    public function test_booking_service_reserves_seats_and_blocks_double_booking(): void
    {
        $screening = Screening::factory()->create(['price' => 10]);
        $ids = $screening->seats()->where('row_number', 3)->limit(2)->pluck('id')->all();
        $service = app(BookingService::class);

        $booking = $service->book($screening, $ids, 'Mari', 'mari@example.com');
        $this->assertSame('20.00', $booking->total_price);

        $this->expectException(ValidationException::class);
        $service->book($screening, $ids, 'Jaan', 'jaan@example.com');
    }

    public function test_cancel_releases_seats(): void
    {
        $screening = Screening::factory()->create();
        $ids = $screening->seats()->limit(2)->pluck('id')->all();
        $service = app(BookingService::class);

        $booking = $service->book($screening, $ids, 'Mari', 'mari@example.com');
        $service->cancel($booking);

        $this->assertTrue($booking->fresh()->isCancelled());
        $this->assertSame(2, count($booking->fresh()->seat_list)); // history kept
        $this->assertSame(0, $screening->seats()->where('status', 'booked')->count());
    }
}
