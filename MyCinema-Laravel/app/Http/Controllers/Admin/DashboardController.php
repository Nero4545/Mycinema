<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Movie;
use App\Models\Screening;
use App\Models\User;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $confirmed = Booking::confirmed();

        $stats = [
            'revenue' => (float) (clone $confirmed)->sum('total_price'),
            'bookings' => (clone $confirmed)->count(),
            'movies' => Movie::count(),
            'users' => User::count(),
            'upcoming' => Screening::upcoming()->count(),
        ];

        $topMovies = Booking::confirmed()
            ->join('screenings', 'screenings.id', '=', 'bookings.screening_id')
            ->join('movies', 'movies.id', '=', 'screenings.movie_id')
            ->selectRaw('movies.title, COUNT(bookings.id) as bookings_count, SUM(bookings.total_price) as revenue')
            ->groupBy('movies.id', 'movies.title')
            ->orderByDesc('revenue')
            ->limit(5)
            ->get();

        // Revenue for each of the last 7 days (days without sales show 0).
        $byDay = Booking::confirmed()
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->get(['created_at', 'total_price'])
            ->groupBy(fn (Booking $b) => $b->created_at->toDateString());

        $last7Days = collect(CarbonPeriod::create(now()->subDays(6)->startOfDay(), now()->startOfDay()))
            ->map(fn (Carbon $day) => [
                'day' => $day,
                'revenue' => (float) ($byDay[$day->toDateString()] ?? collect())->sum('total_price'),
                'bookings' => ($byDay[$day->toDateString()] ?? collect())->count(),
            ]);

        return view('admin.dashboard', compact('stats', 'topMovies', 'last7Days'));
    }

    /** Week view of screenings per day. */
    public function schedule(Request $request): View
    {
        $start = ($request->date('from') ?? today())->startOfDay();
        $days = collect(CarbonPeriod::create($start, $start->copy()->addDays(6)));

        $screenings = Screening::with('movie', 'hall')
            ->withCount(['seats as booked_count' => fn ($q) => $q->where('status', 'booked')])
            ->whereBetween('starts_at', [$start->copy()->startOfDay(), $start->copy()->addDays(6)->endOfDay()])
            ->orderBy('starts_at')
            ->get()
            ->groupBy(fn (Screening $s) => $s->starts_at->toDateString());

        return view('admin.schedule', compact('days', 'screenings', 'start'));
    }
}
