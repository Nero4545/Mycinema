<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ScreeningRequest;
use App\Models\Hall;
use App\Models\Movie;
use App\Models\Screening;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ScreeningController extends Controller
{
    public function index(): View
    {
        return $this->page(null);
    }

    public function edit(Screening $screening): View
    {
        return $this->page($screening);
    }

    public function store(ScreeningRequest $request): RedirectResponse
    {
        Screening::create($request->validated()); // seats are generated automatically

        return redirect()->route('admin.screenings.index')->with('status', 'Screening added.');
    }

    public function update(ScreeningRequest $request, Screening $screening): RedirectResponse
    {
        $data = $request->validated();
        $hallChanged = (int) $data['hall_id'] !== $screening->hall_id;

        if ($hallChanged && $screening->hasBookedSeats()) {
            return back()->withInput()->withErrors([
                'hall_id' => 'Cannot move a screening that already has booked seats to another hall.',
            ]);
        }

        $screening->update($data);

        if ($hallChanged) {
            $screening->generateSeats();
        }

        return redirect()->route('admin.screenings.index')->with('status', 'Screening updated.');
    }

    public function destroy(Screening $screening): RedirectResponse
    {
        $screening->delete();

        return redirect()->route('admin.screenings.index')->with('status', 'Screening deleted.');
    }

    private function page(?Screening $editScreening): View
    {
        return view('admin.screenings.index', [
            'screenings' => Screening::with('movie', 'hall')
                ->withCount(['seats as booked_count' => fn ($q) => $q->where('status', 'booked')])
                ->orderByDesc('starts_at')
                ->paginate(30),
            'movies' => Movie::orderBy('title')->get(['id', 'title']),
            'halls' => Hall::orderBy('id')->get(),
            'editScreening' => $editScreening,
        ]);
    }
}
