@extends('layouts.app')

@section('title', $movie->title)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/movie.css') }}">
@endpush

@section('content')
<div class="container py-4">
    <a href="{{ route('home') }}" class="btn-back">← Back to movies</a>

    <div class="movie-header">
        <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }}">

        <div class="movie-details">
            <span class="movie-genre">{{ $movie->genre }}</span>
            <h1>{{ $movie->title }}</h1>
            @if ($movie->description)
                <p>{!! nl2br(e($movie->description)) !!}</p>
            @else
                <p><em style="color:var(--muted)">No description available.</em></p>
            @endif
            <div class="movie-meta-row">
                <div class="movie-meta-item">
                    <span class="meta-label">Duration</span>
                    <span class="meta-value">{{ $movie->duration }} min</span>
                </div>
                @if ($movie->release_date)
                    <div class="movie-meta-item">
                        <span class="meta-label">Release</span>
                        <span class="meta-value">{{ $movie->release_date->format('Y') }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="sessions-list">
        <h2>Available Sessions</h2>
        @forelse ($screenings as $screening)
            <div class="session-card">
                <div class="session-info">
                    <span class="session-time">{{ $screening->starts_at->format('d M Y, H:i') }}</span>
                    <span class="session-hall">🏛 {{ $screening->hall->name }}</span>
                </div>
                <div style="display:flex;align-items:center;gap:20px">
                    <span class="session-price">{{ number_format($screening->price, 2) }} €</span>
                    <a href="{{ route('bookings.create', $screening) }}" class="btn-accent">Book</a>
                </div>
            </div>
        @empty
            <p style="color:var(--muted)">No sessions available at the moment.</p>
        @endforelse
    </div>
</div>
@endsection
