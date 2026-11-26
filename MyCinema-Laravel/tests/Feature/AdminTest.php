<?php

namespace Tests\Feature;

use App\Models\Hall;
use App\Models\Movie;
use App\Models\Screening;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_regular_user_gets_403(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    }

    public function test_all_admin_pages_render(): void
    {
        Screening::factory()->create();
        $this->actingAs($this->admin());

        foreach (['/admin', '/admin/schedule', '/admin/movies', '/admin/screenings', '/admin/bookings'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_admin_can_add_a_movie_with_poster(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())->post(route('admin.movies.store'), [
            'title' => 'Oppenheimer',
            'genre' => 'Drama',
            'duration' => 180,
            'release_date' => '2023-07-21',
            'poster' => UploadedFile::fake()->image('poster.jpg', 300, 450),
        ])->assertRedirect(route('admin.movies.index'));

        $movie = Movie::where('title', 'Oppenheimer')->firstOrFail();
        $this->assertStringStartsWith('storage/posters/', $movie->poster);
        Storage::disk('public')->assertExists(str_replace('storage/', '', $movie->poster));
    }

    public function test_movie_validation(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.movies.store'), ['title' => '', 'duration' => -5])
            ->assertSessionHasErrors(['title', 'duration']);
    }

    public function test_admin_can_create_a_screening_and_seats_are_generated(): void
    {
        $movie = Movie::factory()->create();
        $hall = Hall::factory()->create(['total_rows' => 3, 'seats_per_row' => 4]);

        $this->actingAs($this->admin())->post(route('admin.screenings.store'), [
            'movie_id' => $movie->id,
            'hall_id' => $hall->id,
            'starts_at' => now()->addDays(3)->format('Y-m-d\TH:i'),
            'price' => 9.5,
        ])->assertRedirect(route('admin.screenings.index'));

        $this->assertSame(12, Screening::firstOrFail()->seats()->count());
    }

    public function test_deleting_a_movie_removes_its_screenings(): void
    {
        $screening = Screening::factory()->create();

        $this->actingAs($this->admin())->delete(route('admin.movies.destroy', $screening->movie));

        $this->assertDatabaseCount('movies', 0);
        $this->assertDatabaseCount('screenings', 0);
        $this->assertDatabaseCount('seats', 0);
    }

    public function test_admin_is_redirected_to_admin_panel_after_login(): void
    {
        $admin = User::factory()->admin()->create(['password' => 'secret123']);

        $this->post('/login', ['email' => $admin->email, 'password' => 'secret123'])
            ->assertRedirect(route('admin.dashboard'));
    }
}
