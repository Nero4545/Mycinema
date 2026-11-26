@extends('admin.layout')

@section('title', 'Statistics')

@section('content')
<h1 class="page-title">Statistics</h1>
<p class="page-subtitle">Overview of the cinema (cancelled bookings are not counted)</p>

<div class="stat-grid">
    <div class="stat-card"><div class="stat-label">Revenue</div><div class="stat-value">{{ number_format($stats['revenue'], 2) }} €</div><div class="stat-sub">all time</div></div>
    <div class="stat-card"><div class="stat-label">Bookings</div><div class="stat-value">{{ $stats['bookings'] }}</div></div>
    <div class="stat-card"><div class="stat-label">Movies</div><div class="stat-value">{{ $stats['movies'] }}</div></div>
    <div class="stat-card"><div class="stat-label">Users</div><div class="stat-value">{{ $stats['users'] }}</div></div>
    <div class="stat-card"><div class="stat-label">Upcoming sessions</div><div class="stat-value">{{ $stats['upcoming'] }}</div></div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="section-card">
            <div class="section-card-header"><h3>🏆 Top Movies by Revenue</h3></div>
            <div class="section-card-body" style="padding:6px 20px">
                @forelse ($topMovies as $m)
                    <div class="top-movie-row">
                        <span class="top-movie-name">{{ $m->title }}</span>
                        <span class="top-movie-stats">
                            <span>{{ $m->bookings_count }} bookings</span>
                            <span class="top-movie-revenue">{{ number_format($m->revenue, 2) }} €</span>
                        </span>
                    </div>
                @empty
                    <p style="color:var(--muted);padding:14px 0;margin:0">No bookings yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="section-card">
            <div class="section-card-header"><h3>📅 Last 7 Days</h3></div>
            <div class="section-card-body" style="padding:16px 20px">
                @php($max = max(1, $last7Days->max('revenue')))
                @foreach ($last7Days as $d)
                    <div style="display:flex;align-items:center;gap:12px;margin-bottom:10px;font-size:.84rem">
                        <span style="width:70px;color:var(--muted)">{{ $d['day']->format('D d.m') }}</span>
                        <div style="flex:1;background:#111;border-radius:4px;height:14px;overflow:hidden">
                            <div style="width:{{ round($d['revenue'] / $max * 100) }}%;height:100%;background:var(--accent)"></div>
                        </div>
                        <span style="width:90px;text-align:right">{{ number_format($d['revenue'], 2) }} €</span>
                        <span style="width:40px;text-align:right;color:var(--muted)">{{ $d['bookings'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
