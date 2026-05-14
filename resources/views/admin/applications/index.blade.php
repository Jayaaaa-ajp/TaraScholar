@extends('layouts.app')

@section('title', 'Students Reviews Dashboard')

@section('content')
    <div style="margin-bottom: 2rem;">
        <h1 style="font-size: 2.5rem; font-weight: 700; color: #0284C7; margin-bottom: 0.5rem;">Students Reviews Dashboard</h1>
        <p class="text-muted">Review and manage student reviews</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Viewers</h3>
            <div class="number">{{ $stats['total'] }}</div>
        </div>
        <div class="stat-card">
            <h3>Viewed</h3>
            <div class="number" style="color: #F59E0B;">{{ $stats['viewed'] }}</div>
        </div>
        <div class="stat-card">
            <h3>Available Scholarships</h3>
            <div class="number" style="color: #10B981;">{{ $stats['available'] }}</div>
        </div>
        <div class="stat-card">
            <h3>Unavailable Scholarships</h3>
            <div class="number" style="color: #EF4444;">{{ $stats['unavailable'] }}</div>
        </div>
    </div>

    @if($applications->count() > 0)
        <div class="card" style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Email</th>
                        <th>Scholarship</th>
                        <th>Applied Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($applications as $application)
                        <tr>
                            <td><strong>{{ $application->user->name }}</strong></td>
                            <td>{{ $application->user->email }}</td>
                            <td>{{ $application->scholarship->title }}</td>
                            <td>{{ $application->created_at->format('M d, Y') }}</td>
                            <td>
                                <span class="badge badge-{{ $application->status }}">
                                    {{ ucfirst($application->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.applications.show', $application) }}" class="btn btn-primary" style="font-size: 0.9rem; padding: 0.5rem 1rem;">Review</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top: 2rem;">
            {{ $applications->links() }}
        </div>
    @else
        <div class="card" style="text-align: center; padding: 3rem;">
            <p style="font-size: 1.1rem; color: #6B7280;">No applications found.</p>
        </div>
    @endif
@endsection
