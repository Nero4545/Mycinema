<?php

namespace Tests\Feature;

use App\Models\Movie;
use App\Models\Screening;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_lists_movies(): void
    {
        Movie::factory()->create(['title' => 'Interstellar']);

        $this->get('/')->assertOk()->assertSee('Interstellar');
    }

    public function test_search_filters_movies_by_title(): void
    {
        Movie::factory()->create(['title' => 'Interstellar']);
        Movie::factory()->create(['title' => 'Barbie']);

        $this->get('/?search=inter')
            ->assertOk()
            ->assertSee('Interstellar')
            ->assertDontSee('Barbie');
    }

    public function test_movie_page_shows_only_upcoming_screenings(): void
    {
        $movie = Movie::factory()->create();
        $future = Screening::factory()->for($movie)->create(['starts_at' => now()->addDay()->setTime(20, 15)]);
        Screening::factory()->for($movie)->past()->create();

        $this->get(route('movies.show', $movie))
            ->assertOk()
            ->assertSee($future->starts_at->format('d M Y, H:i'))
            ->assertSee(route('bookings.create', $future));
    }

    public function test_unknown_movie_returns_404(): void
    {
        $this->get('/movies/999')->assertNotFound();
    }

    public function test_seat_page_renders_the_hall(): void
    {
        $screening = Screening::factory()->create();

        $this->get(route('bookings.create', $screening))
            ->assertOk()
            ->assertSee('Select Seats')
            ->assertSee('SCREEN');

        // 5 rows x 8 seats from HallFactory
        $this->assertSame(40, $screening->seats()->count());
        $this->assertSame(16, $screening->seats()->where('type', 'premium')->count());
    }

    public function test_past_screening_cannot_be_booked(): void
    {
        $screening = Screening::factory()->past()->create();

        $this->get(route('bookings.create', $screening))->assertNotFound();
    }
}
