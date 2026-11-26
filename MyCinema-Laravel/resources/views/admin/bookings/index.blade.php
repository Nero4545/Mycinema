@extends('admin.layout')

@section('title', 'Bookings')

@section('content')
<h1 class="page-title">Bookings</h1>
<p class="page-subtitle">Newest first</p>

<div class="section-card">
    <div class="section-card-header"><h3>🎟️ All Bookings ({{ $bookings->total() }})</h3></div>
    <div class="section-card-body">
        <table class="admin-table">
            <thead>
                <tr><th>#</th><th>Customer</th><th>Movie</th><th>Session</th><th>Seats</th><th>Total</th><th>Status</th><th>Booked at</th><th></th></tr>
            </thead>
            <tbody>
            @forelse ($bookings as $b)
                <tr>
                    <td>{{ $b->id }}</td>
                    <td>
                        {{ $b->name }}<br>
                        <span style="color:var(--muted);font-size:.78rem">{{ $b->email }}{{ $b->user ? '' : ' · guest' }}</span>
                    </td>
                    <td>{{ $b->screening->movie->title }}</td>
                    <td>{{ $b->screening->starts_at->format('d.m.Y H:i') }}</td>
                    <td style="font-size:.8rem">{{ implode(', ', array_map(fn ($s) => 'R'.$s['row'].'S'.$s['seat'], $b->seat_list)) }}</td>
                    <td>{{ number_format($b->total_price, 2) }} €</td>
                    <td><span class="badge-status {{ $b->isCancelled() ? 'badge-cancelled' : 'badge-booked' }}">{{ $b->status }}</span></td>
                    <td>{{ $b->created_at->format('d.m.Y H:i') }}</td>
                    <td>
                        @unless ($b->isCancelled())
                            <form method="POST" action="{{ route('admin.bookings.destroy', $b) }}"
                                  onsubmit="return confirm('Cancel booking #{{ $b->id }} and release its seats?')">
                                @csrf @method('DELETE')
                                <button class="btn-sm-delete" type="submit">Cancel</button>
                            </form>
                        @endunless
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" style="color:var(--muted);text-align:center;padding:30px">No bookings yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $bookings->links() }}</div>
@endsection
