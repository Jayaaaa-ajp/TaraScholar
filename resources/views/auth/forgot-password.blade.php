@extends('layouts.guest')

@section('title', 'Forgot Password - Tara Scholar System')
@section('page-title', 'Reset Your Password')
@section('page-subtitle', 'Enter your email to receive a reset link')

@section('auth-footer')
    Remember your password? <a href="{{ route('login') }}">Sign in here</a>
@endsection

@section('content')
    <!-- Session Status -->
    @if (session('status'))
        <div style="background-color: #10B981; color: white; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.9rem;">
            {{ session('status') }}
        </div>
    @endif

    <div style="margin-bottom: 1.5rem; color: #6B7280; font-size: 0.95rem; line-height: 1.5;">
        Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.
    </div>

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div class="form-group">
            <label for="email" class="form-label">Email Address</label>
            <input id="email" class="form-input" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="Enter your email address">
            @error('email')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">
            Send Reset Link
        </button>
    </form>
@endsection
