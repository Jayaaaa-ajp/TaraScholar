@extends('layouts.app')

@section('title', 'Review Application')

@section('content')
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('admin.applications.index') }}" style="color: var(--sky-blue); text-decoration: none; margin-bottom: 1rem; display: inline-block;">← Back to Applications</a>
        <h1 style="font-size: 2.5rem; font-weight: 700; color: #0284C7; margin-bottom: 0.5rem;">Application Review</h1>
    </div>

    <div class="grid grid-3">
        <div>
            <div class="card">
                <h2 style="font-size: 1.5rem; margin-bottom: 1.5rem; color: var(--dark-sky);">Student Information</h2>
                
                <div style="margin-bottom: 1.5rem;">
                    <h3 style="color: #6B7280; font-size: 0.9rem; text-transform: uppercase; margin-bottom: 0.5rem;">Name</h3>
                    <p style="font-size: 1.1rem; font-weight: 600;">{{ $application->applicant_name ?? $application->user->name }}</p>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <h3 style="color: #6B7280; font-size: 0.9rem; text-transform: uppercase; margin-bottom: 0.5rem;">Email</h3>
                    <p style="font-size: 1rem;">{{ $application->applicant_email ?? $application->user->email }}</p>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <h3 style="color: #6B7280; font-size: 0.9rem; text-transform: uppercase; margin-bottom: 0.5rem;">Phone</h3>
                    <p style="font-size: 1rem;">{{ $application->applicant_phone ?? $application->user->phone ?? 'N/A' }}</p>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <h3 style="color: #6B7280; font-size: 0.9rem; text-transform: uppercase; margin-bottom: 0.5rem;">Address</h3>
                    <p style="font-size: 1rem;">{{ $application->applicant_address ?? $application->user->address ?? 'N/A' }}</p>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <h3 style="color: #6B7280; font-size: 0.9rem; text-transform: uppercase; margin-bottom: 0.5rem;">Viewed Date</h3>
                    <p style="font-size: 1rem;">{{ $application->created_at->format('F d, Y H:i') }}</p>
                </div>

                <div>
                    <h3 style="color: #6B7280; font-size: 0.9rem; text-transform: uppercase; margin-bottom: 0.5rem;">Current Status</h3>
                    <span class="badge badge-{{ $application->status }}" style="font-size: 1rem; padding: 0.5rem 1rem;">
                        {{ ucfirst($application->status) }}
                    </span>
                </div>
            </div>
        </div>

        <div>
            <div class="card">
                <h2 style="font-size: 1.5rem; margin-bottom: 1.5rem; color: var(--dark-sky);">Scholarship Details</h2>
                
                <div style="margin-bottom: 1.5rem;">
                    <h3 style="color: #6B7280; font-size: 0.9rem; text-transform: uppercase; margin-bottom: 0.5rem;">Scholarship</h3>
                    <p style="font-size: 1.1rem; font-weight: 600;">{{ $application->scholarship->title }}</p>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <h3 style="color: #6B7280; font-size: 0.9rem; text-transform: uppercase; margin-bottom: 0.5rem;">Provider</h3>
                    <p style="font-size: 1rem;">{{ $application->scholarship->provider }}</p>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <h3 style="color: #6B7280; font-size: 0.9rem; text-transform: uppercase; margin-bottom: 0.5rem;">Amount</h3>
                    <p style="font-size: 1.25rem; font-weight: 700; color: var(--sky-blue);">₱ {{ number_format($application->scholarship->amount, 2) }}</p>
                </div>

                <div>
                    <h3 style="color: #6B7280; font-size: 0.9rem; text-transform: uppercase; margin-bottom: 0.5rem;">Deadline</h3>
                    <p style="font-size: 1rem;">{{ $application->scholarship->application_deadline->format('F d, Y') }}</p>
                </div>
            </div>
        </div>

        <div>
            @if($application->application_letter)
                <div class="card">
                    <h2 style="font-size: 1.5rem; margin-bottom: 1rem; color: var(--dark-sky);">Application Letter</h2>
                    <div style="background-color: #F9FAFB; padding: 1rem; border-radius: 6px; line-height: 1.6;">
                        {{ $application->application_letter }}
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
