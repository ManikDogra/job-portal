@extends('layout')

@section('title', 'Post a Job')

@section('content')
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <h1>Post a New Job</h1>

        <form method="POST" action="{{ route('employer.jobs.store') }}">
            @csrf

            <div class="form-group">
                <label for="title">Job Title</label>
                <input type="text" id="title" name="title" required value="{{ old('title') }}">
                @error('title') <span style="color: red; font-size: 0.9rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" required>{{ old('description') }}</textarea>
                @error('description') <span style="color: red; font-size: 0.9rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="company">Company Name</label>
                <input type="text" id="company" name="company" required value="{{ old('company') }}">
                @error('company') <span style="color: red; font-size: 0.9rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="location">Location</label>
                <input type="text" id="location" name="location" required value="{{ old('location') }}">
                @error('location') <span style="color: red; font-size: 0.9rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="salary_range">Salary Range (Optional)</label>
                <input type="text" id="salary_range" name="salary_range" placeholder="e.g., $50k - $80k" value="{{ old('salary_range') }}">
                @error('salary_range') <span style="color: red; font-size: 0.9rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="job_type">Job Type</label>
                <select id="job_type" name="job_type" required>
                    <option value="">Select Job Type</option>
                    <option value="Full-time" {{ old('job_type') == 'Full-time' ? 'selected' : '' }}>Full-time</option>
                    <option value="Part-time" {{ old('job_type') == 'Part-time' ? 'selected' : '' }}>Part-time</option>
                    <option value="Contract" {{ old('job_type') == 'Contract' ? 'selected' : '' }}>Contract</option>
                </select>
                @error('job_type') <span style="color: red; font-size: 0.9rem;">{{ $message }}</span> @enderror
            </div>

            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-success">Post Job</button>
                <a href="{{ route('employer.dashboard') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
