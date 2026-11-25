@extends('layouts.app')

@section('title', 'My Bookings')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/my-bookings.css') }}">
@endpush

@section('content')
<div class="container py-5">
    <a href="{{ route('home') }}" class="btn-back-link">← Back to Movies</a>

    <div class="page-heading">
        <span class="label-tag">Account</span>
        <h1>My Bookings</h1>
    </div>

    @if ($bookings->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">🎟️</div>
            <h3>No Bookings Yet</h3>
            <p style="margin-bottom:24px">You haven't booked any tickets yet. Browse what's showing now!</p>
            <a href="{{ route('home') }}" class="btn-browse">Browse Movies</a>
        </div>
    @else
        <div class="stats-bar">
            <div class="stats-bar-item"><div class="s-label">Total Bookings</div><div class="s-value">{{ $stats['bookings'] }}</div></div>
            <div class="stats-bar-item"><div class="s-label">Tickets</div><div class="s-value">{{ $stats['tickets'] }}</div></div>
            <div class="stats-bar-item"><div class="s-label">Total Spent</div><div class="s-value">{{ number_format($stats['spent'], 0) }} €</div></div>
            <div class="stats-bar-item"><div class="s-label">Upcoming</div><div class="s-value">{{ $stats['upcoming'] }}</div></div>
        </div>

        @foreach ($bookings as $booking)
            @php
                $screening = $booking->screening;
                $isPast = ! $screening->isUpcoming();
            @endphp
            <div class="booking-card {{ $isPast ? 'past' : '' }} {{ $booking->isCancelled() ? 'cancelled' : '' }}">
                <div class="booking-poster">
                    <img src="{{ $screening->movie->poster_url }}" alt="{{ $screening->movie->title }}">
                </div>

                <div class="booking-content">
                    <h3 class="booking-title">{{ $screening->movie->title }}</h3>
                    <div class="booking-meta">
                        <span>📅 {{ $screening->starts_at->format('d M Y') }}</span>
                        <span>🕐 {{ $screening->starts_at->format('H:i') }}</span>
                        <span>🏛 {{ $screening->hall->name }}</span>
                        <span style="color:var(--muted);font-size:.75rem">Booked {{ $booking->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="seats-row">
                        @foreach ($booking->seat_list as $seat)
                            <span class="seat-pill {{ $seat['type'] === 'premium' ? 'premium' : 'booked' }}">
                                {{ $seat['type'] === 'premium' ? '★' : '🪑' }} R{{ $seat['row'] }} S{{ $seat['seat'] }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <div class="booking-right">
                    @if ($booking->isCancelled())
                        <span class="tag-cancelled">Cancelled</span>
                    @else
                        <span class="{{ $isPast ? 'tag-past' : 'tag-upcoming' }}">{{ $isPast ? 'Past' : 'Upcoming' }}</span>
                    @endif
                    <div style="text-align:right">
                        <div class="booking-total-label">Total</div>
                        <div class="booking-total">{{ number_format($booking->total_price, 2) }} €</div>
                    </div>
                    @can('cancel-booking', $booking)
                        <form method="POST" action="{{ route('my-bookings.cancel', $booking) }}"
                              onsubmit="return confirm('Cancel this booking and release the seats?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-cancel-booking">Cancel</button>
                        </form>
                    @endcan
                </div>
            </div>
        @endforeach
    @endif
</div>
@endsection
