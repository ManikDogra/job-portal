@extends('layout')

@section('title', 'Browse Jobs')

@section('content')
    <div class="hero">
        <h1>Find Your Dream Job</h1>
        <p>Search and apply to thousands of jobs</p>
    </div>

    <h2>Open Positions</h2>

    @if($jobs->count() > 0)
        <div class="grid">
            @foreach($jobs as $job)
                <a href="{{ route('jobs.show', $job) }}" style="text-decoration: none; color: inherit;">
                    <div class="job-card">
                        <div class="job-title">{{ $job->title }}</div>
                        <div class="job-company">{{ $job->company }}</div>
                        <div class="job-location">📍 {{ $job->location }}</div>
                        @if($job->salary_range)
                            <div class="job-salary">💰 {{ $job->salary_range }}</div>
                        @endif
                        <div>
                            <span class="badge badge-primary">{{ $job->job_type }}</span>
                            <span class="badge badge-success">{{ $job->applications()->count() }} Applications</span>
                        </div>
                        <p class="card-text">{{ Str::limit($job->description, 100) }}</p>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="pagination">
            {{ $jobs->links() }}
        </div>
    @else
        <div class="card">
            <p>No jobs available at the moment.</p>
        </div>
    @endif
@endsection
