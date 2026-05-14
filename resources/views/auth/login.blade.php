@extends('layouts.guest')

@section('title', 'Login - Tara Scholar System')
@section('page-title', 'Welcome Back')
@section('page-subtitle', 'Sign in to your account')

@section('auth-footer')
    Don't have an account? <a href="{{ route('register') }}">Register here</a>
@endsection

@section('content')
    <!-- Session Status -->
    @if (session('status'))
        <div style="background-color: #10B981; color: white; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.9rem;">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="form-group">
            <label for="email" class="form-label">Email Address</label>
            <input id="email" class="form-input" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="Enter your email">
            @error('email')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input id="password" class="form-input" type="password" name="password" required autocomplete="current-password" placeholder="Enter your password">
            @error('password')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="checkbox-group">
            <input id="remember_me" type="checkbox" class="checkbox-input" name="remember">
            <label for="remember_me" class="checkbox-label">Remember me</label>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" style="color: var(--sky-blue); text-decoration: none; font-size: 0.9rem; font-weight: 500;">
                    Forgot your password?
                </a>
            @endif
        </div>

        <button type="submit" class="btn btn-primary">
            Sign In
        </button>
    </form>
@endsection
