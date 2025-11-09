@extends('layout')

@section('title', 'Apply for Job')

@section('content')
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <h1>Apply for {{ $job->title }}</h1>
        <p style="color: #7f8c8d; margin-bottom: 1.5rem;">{{ $job->company }} • {{ $job->location }}</p>

        <form method="POST" action="{{ route('applicant.applications.store', $job) }}" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="resume">Upload Resume (PDF, DOC, DOCX)</label>
                <input type="file" id="resume" name="resume" required accept=".pdf,.doc,.docx">
                <small style="color: #7f8c8d;">Maximum file size: 2MB</small>
                @error('resume') <span style="color: red; font-size: 0.9rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="cover_letter">Cover Letter (Optional)</label>
                <textarea id="cover_letter" name="cover_letter" placeholder="Tell us why you're interested in this position..."></textarea>
                @error('cover_letter') <span style="color: red; font-size: 0.9rem;">{{ $message }}</span> @enderror
            </div>

            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-success">Submit Application</button>
                <a href="{{ route('jobs.show', $job) }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
