@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="container">
    <div class="auth-card">
        <h1>Login</h1>
        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember" style="color:#aaa;font-size:.85rem">Remember me</label>
            </div>
            <button type="submit" class="btn-auth">Login</button>
            <p class="auth-switch">No account yet? <a href="{{ route('register') }}">Create one</a></p>
        </form>
    </div>
</div>
@endsection
