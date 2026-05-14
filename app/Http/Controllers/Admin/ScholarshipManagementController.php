<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use Illuminate\Http\Request;

class ScholarshipManagementController extends Controller
{
    // Middleware is already applied at route level

    public function index()
    {
        $scholarships = Scholarship::latest()->paginate(10);
        return view('admin.scholarships.index', compact('scholarships'));
    }

    public function create()
    {
        return view('admin.scholarships.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'provider' => 'required|string|max:255',
            'requirements' => 'required|string',
            'application_deadline' => 'required|date|after:today',
            'status' => 'required|in:active,closed,archived',
            'url' => 'nullable|url|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('scholarship-photos', 'public');
        }

        Scholarship::create($validated);

        return redirect()->route('admin.scholarships.index')->with('success', 'Scholarship created successfully!');
    }

    public function edit(Scholarship $scholarship)
    {
        return view('admin.scholarships.edit', compact('scholarship'));
    }

    public function update(Request $request, Scholarship $scholarship)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'provider' => 'required|string|max:255',
            'requirements' => 'required|string',
            'application_deadline' => 'required|date',
            'status' => 'required|in:active,closed,archived',
            'url' => 'nullable|url|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($scholarship->photo) {
                \Storage::disk('public')->delete($scholarship->photo);
            }
            $validated['photo'] = $request->file('photo')->store('scholarship-photos', 'public');
        }

        $scholarship->update($validated);

        return redirect()->route('admin.scholarships.index')->with('success', 'Scholarship updated successfully!');
    }

    public function destroy(Scholarship $scholarship)
    {
        // Delete photo if exists
        if ($scholarship->photo) {
            \Storage::disk('public')->delete($scholarship->photo);
        }

        $scholarship->delete();
        return redirect()->route('admin.scholarships.index')->with('success', 'Scholarship deleted successfully!');
    }
}
