@extends('layouts.app')

@section('title', $search ? 'Search: '.$search : 'Now Showing')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endpush

@section('content')
@unless ($search)
<section class="hero">
    <div class="hero__bg"></div>
    <div class="hero__content">
        <p class="hero__label">Welcome to</p>
        <h1 class="hero__title">{{ config('app.name', 'MyCinema') }}</h1>
        <p class="hero__sub">Book your seat. Feel the magic.</p>
        <form class="hero__search" method="GET" action="{{ route('home') }}">
            <input type="search" name="search" placeholder="Search for a movie…">
            <button type="submit">Search</button>
        </form>
    </div>
</section>
@endunless

<div class="container py-5">

    @if ($search)
        <div class="page-heading mb-4">
            <span class="label-tag">Search</span>
            <h1>Results for <em>"{{ $search }}"</em></h1>
        </div>
    @else
        @if ($todayMovies->isNotEmpty())
            <div class="section-block mb-5">
                <div class="section-header">
                    <span class="section-dot"></span>
                    <h2 class="section-title">Today on Screen</h2>
                    <span class="section-count">{{ $todayMovies->count() }} {{ Str::plural('film', $todayMovies->count()) }}</span>
                </div>
                <div class="today-strip">
                    @foreach ($todayMovies as $m)
                        <a href="{{ route('movies.show', $m) }}" class="today-card">
                            <img src="{{ $m->poster_url }}" alt="{{ $m->title }}">
                            <div class="today-card__info">
                                <span class="today-card__title">{{ $m->title }}</span>
                                @if ($m->upcoming_count)
                                    <span class="today-card__sessions">{{ $m->upcoming_count }} sessions</span>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="section-header mb-3">
            <span class="section-dot"></span>
            <h2 class="section-title">Now Showing</h2>
            <span class="section-count">{{ $movies->count() }} films</span>
        </div>

        @if ($genres->isNotEmpty())
            <div class="genre-filters mb-4" id="genreFilters">
                <button class="genre-btn active" data-genre="all">All</button>
                @foreach ($genres as $g)
                    <button class="genre-btn" data-genre="{{ $g }}">{{ $g }}</button>
                @endforeach
            </div>
        @endif
    @endif

    @if ($movies->isEmpty())
        <p class="no-results">No movies found.</p>
    @else
        <div class="row g-4" id="movieGrid">
            @foreach ($movies as $movie)
                <div class="col-6 col-md-4 col-lg-3 movie-col" data-genre="{{ $movie->genre }}">
                    <div class="movie-card">
                        <div class="movie-card__poster-wrap">
                            <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }}" class="movie-card__poster" loading="lazy">
                            @if ($movie->upcoming_count > 0)
                                <div class="session-badge">{{ $movie->upcoming_count }} sessions</div>
                            @endif
                            <div class="movie-card__overlay">
                                <a href="{{ route('movies.show', $movie) }}" class="btn-view">View Sessions</a>
                            </div>
                        </div>
                        <div class="movie-card__body">
                            <h5 class="movie-card__title">{{ $movie->title }}</h5>
                            <div class="movie-card__meta">
                                <span class="genre-tag">{{ $movie->genre }}</span>
                                <span class="duration">{{ $movie->duration }} min</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <p class="no-results" id="noResults" style="display:none">No movies in this genre.</p>
    @endif
</div>
@endsection

@push('scripts')
<script>
// Client-side genre filter
const filterBtns = document.querySelectorAll('.genre-btn');
const movieCols = document.querySelectorAll('.movie-col');
const noResults = document.getElementById('noResults');

filterBtns.forEach(btn => btn.addEventListener('click', () => {
    filterBtns.forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    const genre = btn.dataset.genre.toLowerCase();
    let visible = 0;
    movieCols.forEach(col => {
        const genres = (col.dataset.genre || '').toLowerCase().split(',').map(g => g.trim());
        const match = genre === 'all' || genres.includes(genre);
        col.style.display = match ? '' : 'none';
        if (match) visible++;
    });
    if (noResults) noResults.style.display = visible === 0 ? 'block' : 'none';
}));
</script>
@endpush
