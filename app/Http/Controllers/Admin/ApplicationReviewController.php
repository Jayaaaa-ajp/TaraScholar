<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ScholarshipApplication;
use App\Models\Scholarship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationReviewController extends Controller
{
    // Middleware is already applied at route level

    public function index()
    {
        $applications = ScholarshipApplication::with(['user', 'scholarship', 'reviewedBy'])
            ->latest()
            ->paginate(15);

        $stats = [
            'available' => Scholarship::where('status', 'active')
                ->where('application_deadline', '>', now())
                ->count(),
            'unavailable' => Scholarship::where(function ($query) {
                $query->where('status', '!=', 'active')
                    ->orWhere('application_deadline', '<=', now());
            })->count(),
            'total' => ScholarshipApplication::count(),
            'viewed' => ScholarshipApplication::where('status', 'viewed')->count(),
        ];

        return view('admin.applications.index', compact('applications', 'stats'));
    }

    public function show(ScholarshipApplication $application)
    {
        return view('admin.applications.show', compact('application'));
    }

    public function approve(Request $request, ScholarshipApplication $application)
    {
        $application->update([
            'status' => 'approved',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Application approved successfully!');
    }

    public function reject(Request $request, ScholarshipApplication $application)
    {
        $validated = $request->validate([
            'reason' => 'nullable|string|max:1000',
        ]);

        $application->update([
            'status' => 'rejected',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Application rejected successfully!');
    }
}

