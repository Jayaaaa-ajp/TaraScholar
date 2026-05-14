@extends('layouts.app')

@section('title', 'Create Scholarship')

@section('content')
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('admin.scholarships.index') }}" style="color: var(--sky-blue); text-decoration: none; margin-bottom: 1rem; display: inline-block;">← Back to Scholarships</a>
        <h1 style="font-size: 2.5rem; font-weight: 700; color: #0284C7; margin-bottom: 0.5rem;">Create New Scholarship</h1>
    </div>

    <div class="card" style="max-width: 800px;">
        <form action="{{ route('admin.scholarships.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="title">Scholarship Title *</label>
                <input type="text" name="title" id="title" value="{{ old('title') }}" required>
                @error('title') <span style="color: #EF4444; font-size: 0.9rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="provider">Provider/Organization *</label>
                <input type="text" name="provider" id="provider" value="{{ old('provider') }}" required>
                @error('provider') <span style="color: #EF4444; font-size: 0.9rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="photo">Company Logo/Photo</label>
                <input type="file" name="photo" id="photo" accept="image/*">
                <p class="text-muted" style="margin-top: 0.5rem;">Optional: Upload a logo or photo for the scholarship provider (JPG, PNG, GIF)</p>
                @error('photo') <span style="color: #EF4444; font-size: 0.9rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="amount">Scholarship Amount (₱) *</label>
                <input type="number" name="amount" id="amount" value="{{ old('amount') }}" step="0.01" required>
                @error('amount') <span style="color: #EF4444; font-size: 0.9rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="description">Description *</label>
                <textarea name="description" id="description" required>{{ old('description') }}</textarea>
                @error('description') <span style="color: #EF4444; font-size: 0.9rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="requirements">Requirements *</label>
                <textarea name="requirements" id="requirements" required>{{ old('requirements') }}</textarea>
                <p class="text-muted" style="margin-top: 0.5rem;">Separate requirements with line breaks</p>
                @error('requirements') <span style="color: #EF4444; font-size: 0.9rem;">{{ $message }}</span> @enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="application_deadline">Application Deadline *</label>
                    <input type="date" name="application_deadline" id="application_deadline" value="{{ old('application_deadline') }}" required>
                    @error('application_deadline') <span style="color: #EF4444; font-size: 0.9rem;">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="status">Status *</label>
                    <select name="status" id="status" required>
                        <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="closed" {{ old('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                        <option value="archived" {{ old('status') === 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                    @error('status') <span style="color: #EF4444; font-size: 0.9rem;">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="url">External Application Link</label>
                <input type="url" name="url" id="url" value="{{ old('url') }}" placeholder="https://example.com/apply">
                <p class="text-muted" style="margin-top: 0.5rem;">Optional: Link to the official scholarship application website</p>
                @error('url') <span style="color: #EF4444; font-size: 0.9rem;">{{ $message }}</span> @enderror
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-success">Create Scholarship</button>
                <a href="{{ route('admin.scholarships.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
