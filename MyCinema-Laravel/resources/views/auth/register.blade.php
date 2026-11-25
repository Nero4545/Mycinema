@extends('layouts.app')

@section('title', 'Create an Account')

@section('content')
<div class="container">
    <div class="auth-card">
        <h1>Create an Account</h1>
        <form method="POST" action="{{ route('register') }}" novalidate>
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Full name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" minlength="6" required>
            </div>
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Repeat password</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
            </div>
            <button type="submit" class="btn-auth">Register</button>
            <p class="auth-switch">Already have an account? <a href="{{ route('login') }}">Login here</a></p>
        </form>
    </div>
</div>
@endsection
