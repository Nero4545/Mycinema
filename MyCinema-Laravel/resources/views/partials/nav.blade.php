<nav class="navbar navbar-expand-lg site-nav">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">🎬 {{ config('app.name', 'MyCinema') }}</a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <form class="search-form d-flex ms-lg-4 my-2 my-lg-0" method="GET" action="{{ route('home') }}">
                <input type="search" name="search" class="form-control" placeholder="Search movies…"
                       value="{{ request('search') }}" aria-label="Search movies">
                <button type="submit">Search</button>
            </form>

            <ul class="navbar-nav ms-auto align-items-center">
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2"
                           href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=ff6f00&color=fff&rounded=true&size=64"
                                 width="32" height="32" class="avatar-ring" alt="">
                            <span>{{ auth()->user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><h6 class="dropdown-header">{{ auth()->user()->email }}</h6></li>
                            @if (Route::has('my-bookings'))
                                <li><a class="dropdown-item" href="{{ route('my-bookings') }}">🎟 My Bookings</a></li>
                            @endif
                            @if (auth()->user()->isAdmin() && Route::has('admin.dashboard'))
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">🛠 Admin Panel</a></li>
                            @endif
                            @if (Route::has('logout'))
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">🚪 Logout</button>
                                    </form>
                                </li>
                            @endif
                        </ul>
                    </li>
                @else
                    @if (Route::has('login'))
                        <li class="nav-item">
                            <a class="btn-login" href="{{ route('login') }}">Login / Sign up</a>
                        </li>
                    @endif
                @endauth
            </ul>
        </div>
    </div>
</nav>
