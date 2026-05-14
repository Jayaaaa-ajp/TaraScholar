@extends('layouts.guest')

@section('title', 'Verify Email - Tara Scholar System')
@section('page-title', 'Verify Your Email')
@section('page-subtitle', 'Check your inbox for the verification link')

@section('auth-footer')
    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
        @csrf
        <button type="submit" style="background: none; border: none; color: var(--sky-blue); text-decoration: none; font-weight: 500; cursor: pointer;">Log Out</button>
    </form>
@endsection

@section('content')
    <div style="margin-bottom: 1.5rem; color: #6B7280; font-size: 0.95rem; line-height: 1.5;">
        Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn't receive the email, we will gladly send you another.
    </div>

    @if (session('status') == 'verification-link-sent')
        <div style="background-color: #10B981; color: white; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.9rem;">
            A new verification link has been sent to the email address you provided during registration.
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf

        <button type="submit" class="btn btn-primary">
            Resend Verification Email
        </button>
    </form>
@endsection
