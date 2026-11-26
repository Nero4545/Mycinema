@extends('admin.layout')

@section('title', 'Sessions')

@section('content')
<h1 class="page-title">{{ $editScreening ? 'Edit Session' : 'Sessions' }}</h1>
<p class="page-subtitle">Seats are generated automatically from the hall size</p>

<div class="admin-form">
    <h3>{{ $editScreening ? '✏️ Edit Session' : '➕ Add New Session' }}</h3>
    <form method="POST"
          action="{{ $editScreening ? route('admin.screenings.update', $editScreening) : route('admin.screenings.store') }}">
        @csrf
        @if ($editScreening) @method('PUT') @endif

        <div class="form-row cols-4">
            <div>
                <label class="form-label" for="movie_id">Movie *</label>
                <select class="form-select" id="movie_id" name="movie_id" required>
                    @foreach ($movies as $m)
                        <option value="{{ $m->id }}" @selected(old('movie_id', $editScreening?->movie_id) == $m->id)>{{ $m->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label" for="hall_id">Hall *</label>
                <select class="form-select" id="hall_id" name="hall_id" required>
                    @foreach ($halls as $h)
                        <option value="{{ $h->id }}" @selected(old('hall_id', $editScreening?->hall_id) == $h->id)>
                            {{ $h->name }} ({{ $h->total_rows }}×{{ $h->seats_per_row }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label" for="starts_at">Date &amp; time *</label>
                <input class="form-control" type="datetime-local" id="starts_at" name="starts_at" required
                       value="{{ old('starts_at', $editScreening?->starts_at->format('Y-m-d\TH:i')) }}">
            </div>
            <div>
                <label class="form-label" for="price">Price (€) *</label>
                <input class="form-control" type="number" step="0.01" min="0" id="price" name="price" required
                       value="{{ old('price', $editScreening?->price) }}">
            </div>
        </div>

        <div style="display:flex;gap:10px">
            <button class="btn-primary-admin" type="submit">{{ $editScreening ? 'Save changes' : 'Add session' }}</button>
            @if ($editScreening)
                <a href="{{ route('admin.screenings.index') }}" class="btn-cancel-admin">Cancel</a>
            @endif
        </div>
    </form>
</div>

<div class="section-card">
    <div class="section-card-header"><h3>🕐 All Sessions ({{ $screenings->total() }})</h3></div>
    <div class="section-card-body">
        <table class="admin-table">
            <thead>
                <tr><th>Movie</th><th>Hall</th><th>Date &amp; time</th><th>Price</th><th>Sold</th><th></th></tr>
            </thead>
            <tbody>
            @foreach ($screenings as $s)
                <tr style="{{ $s->isUpcoming() ? '' : 'opacity:.5' }}">
                    <td><strong>{{ $s->movie->title }}</strong></td>
                    <td>{{ $s->hall->name }}</td>
                    <td>{{ $s->starts_at->format('d.m.Y H:i') }}</td>
                    <td>{{ number_format($s->price, 2) }} €</td>
                    <td>{{ $s->booked_count }} / {{ $s->hall->capacity() }}</td>
                    <td style="white-space:nowrap">
                        <a href="{{ route('admin.screenings.edit', $s) }}" class="btn-sm-edit">Edit</a>
                        <form method="POST" action="{{ route('admin.screenings.destroy', $s) }}" style="display:inline"
                              onsubmit="return confirm('Delete this session and all its bookings?')">
                            @csrf @method('DELETE')
                            <button class="btn-sm-delete" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $screenings->links() }}</div>
@endsection
