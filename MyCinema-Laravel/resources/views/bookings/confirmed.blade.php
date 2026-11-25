@extends('layouts.app')

@section('title', 'Booking Confirmed')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/confirmation.css') }}">
@endpush

@section('content')
@php($screening = $booking->screening)
<div class="container">
    <div class="confirmation-box">
        <div class="icon">🎟️</div>
        <h1>Booking Confirmed!</h1>
        <p class="subtitle">Thank you, <strong>{{ $booking->name }}</strong></p>
        <p class="email-note">✉️ Tickets sent to {{ $booking->email }}</p>

        <div class="summary">
            <h5>{{ $screening->movie->title }}</h5>
            <p><strong>📅 Date &amp; Time</strong> <span>{{ $screening->starts_at->format('d M Y, H:i') }}</span></p>
            <p><strong>🏛 Hall</strong> <span>{{ $screening->hall->name }}</span></p>
            <p><strong>🎫 Tickets</strong> <span>{{ $booking->ticketCount() }} seat(s)</span></p>
            <ul>
                @foreach ($booking->seatLabels() as $label)
                    <li>{{ $label }}</li>
                @endforeach
            </ul>
            <div class="total-row">
                <span class="total-label">Total Paid</span>
                <span class="total-amount">{{ number_format($booking->total_price, 2) }} €</span>
            </div>
        </div>

        <a href="{{ route('home') }}" class="btn-accent">← Back to Movies</a>
        @if (auth()->check() && Route::has('my-bookings'))
            <a href="{{ route('my-bookings') }}" class="btn-accent" style="margin-left:8px">My Bookings</a>
        @endif
    </div>
</div>
@endsection
