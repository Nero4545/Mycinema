<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — Admin — {{ config('app.name', 'MyCinema') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="admin-wrap">
    <aside class="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            🎬 {{ config('app.name', 'MyCinema') }}
            <span>Admin Panel</span>
        </a>
        <nav>
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><span class="nav-icon">📊</span> Statistics</a>
            <a href="{{ route('admin.schedule') }}" class="nav-link {{ request()->routeIs('admin.schedule') ? 'active' : '' }}"><span class="nav-icon">📅</span> Schedule</a>
            <a href="{{ route('admin.movies.index') }}" class="nav-link {{ request()->routeIs('admin.movies.*') ? 'active' : '' }}"><span class="nav-icon">🎬</span> Movies</a>
            <a href="{{ route('admin.screenings.index') }}" class="nav-link {{ request()->routeIs('admin.screenings.*') ? 'active' : '' }}"><span class="nav-icon">🕐</span> Sessions</a>
            <a href="{{ route('admin.bookings.index') }}" class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}"><span class="nav-icon">🎟️</span> Bookings</a>
            <a href="{{ route('home') }}" class="nav-link"><span class="nav-icon">🌐</span> View site</a>
        </nav>
        <div class="sidebar-footer">
            <div style="color:#aaa;font-size:.82rem;margin-bottom:6px">{{ auth()->user()->name }}</div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="background:none;border:0;padding:0;color:var(--muted);font-size:.82rem">🚪 Logout</button>
            </form>
        </div>
    </aside>

    <main class="admin-main">
        @if (session('status'))
            <div class="alert-admin">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert-admin" style="background:rgba(231,76,60,.12);border-color:rgba(231,76,60,.35);color:#ff8a7d">
                @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        @yield('content')
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
