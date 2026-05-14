@extends('layouts.guest')

@section('title', 'Confirm Password - Tara Scholar System')
@section('page-title', 'Confirm Your Password')
@section('page-subtitle', 'Please verify your identity to continue')

@section('auth-footer')
    <a href="{{ route('login') }}">Back to Login</a>
@endsection

@section('content')
    <div style="margin-bottom: 1.5rem; color: #6B7280; font-size: 0.95rem; line-height: 1.5;">
        This is a secure area of the application. Please confirm your password before continuing.
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password -->
        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input id="password" class="form-input" type="password" name="password" required autocomplete="current-password" placeholder="Enter your password">
            @error('password')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">
            Confirm Password
        </button>
    </form>
@endsection
