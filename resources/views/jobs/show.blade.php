@extends('layout')

@section('title', $job->title)

@section('content')
    <div class="card">
        <h1 style="margin-bottom: 1rem;">{{ $job->title }}</h1>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
            <div>
                <h3 style="color: #7f8c8d; margin-bottom: 0.5rem;">Company</h3>
                <p style="font-size: 1.2rem;">{{ $job->company }}</p>

                <h3 style="color: #7f8c8d; margin-bottom: 0.5rem; margin-top: 1rem;">Location</h3>
                <p style="font-size: 1.2rem;">{{ $job->location }}</p>
            </div>
            <div>
                <h3 style="color: #7f8c8d; margin-bottom: 0.5rem;">Job Type</h3>
                <p><span class="badge badge-primary">{{ $job->job_type }}</span></p>

                @if($job->salary_range)
                    <h3 style="color: #7f8c8d; margin-bottom: 0.5rem; margin-top: 1rem;">Salary Range</h3>
                    <p style="font-size: 1.2rem; color: #27ae60;">{{ $job->salary_range }}</p>
                @endif
            </div>
        </div>

        <h3>About This Job</h3>
        <p style="line-height: 1.6; margin-bottom: 2rem;">{{ $job->description }}</p>

        <div style="margin-bottom: 2rem;">
            <strong>Posted by:</strong> {{ $job->user->name }} | <strong>Posted:</strong> {{ $job->created_at->diffForHumans() }}
        </div>

        @auth
            @if(auth()->user()->isApplicant())
                <a href="{{ route('applicant.applications.create', $job) }}" class="btn btn-primary">Apply Now</a>
            @elseif(auth()->user()->isEmployer() && auth()->user()->id === $job->user_id)
                <div class="action-buttons">
                    <a href="{{ route('employer.jobs.edit', $job) }}" class="btn btn-primary">Edit</a>
                    <form method="POST" action="{{ route('employer.jobs.close', $job) }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-secondary">Close Job</button>
                    </form>
                    <form method="POST" action="{{ route('employer.jobs.destroy', $job) }}" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </div>
            @endif
        @else
            <a href="{{ route('login') }}" class="btn btn-primary">Login to Apply</a>
        @endauth
    </div>

    <div class="card">
        <h3>Job Statistics</h3>
        <p><strong>Total Applications:</strong> {{ $job->applications()->count() }}</p>
        <p><strong>Pending Applications:</strong> {{ $job->applications()->where('status', 'pending')->count() }}</p>
        <p><strong>Accepted Applications:</strong> {{ $job->applications()->where('status', 'accepted')->count() }}</p>
    </div>
@endsection
