@extends('layout')

@section('title', 'Home')

@section('content')
    <div class="hero">
        <h1>Welcome to Job Portal</h1>
        <p>Find your perfect job or hire the best candidates</p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="{{ route('jobs.index') }}" class="btn btn-primary" style="background-color: white; color: #667eea; padding: 0.75rem 1.5rem; font-size: 1.1rem;">Browse Jobs</a>
            @guest
                <a href="{{ route('register') }}" class="btn btn-primary" style="padding: 0.75rem 1.5rem; font-size: 1.1rem;">Get Started</a>
            @endguest
        </div>
    </div>

    <div style="text-align: center; margin-bottom: 3rem;">
        <h2>How It Works</h2>
        <div class="grid">
            <div class="card">
                <h3>For Applicants</h3>
                <p>Create a profile, upload your resume, and apply to jobs that match your skills.</p>
            </div>
            <div class="card">
                <h3>For Employers</h3>
                <p>Post job openings, review applications, and hire the perfect candidate.</p>
            </div>
            <div class="card">
                <h3>For Admins</h3>
                <p>Manage the platform, view analytics, and ensure smooth operations.</p>
            </div>
        </div>
    </div>

    <div class="card">
        <h2>Featured Jobs</h2>
        @php
            $featured = \App\Models\Job::where('status', 'open')->latest()->take(6)->get();
        @endphp
        @if($featured->count() > 0)
            <div class="grid">
                @foreach($featured as $job)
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
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
            <div style="text-align: center; margin-top: 2rem;">
                <a href="{{ route('jobs.index') }}" class="btn btn-primary">View All Jobs</a>
            </div>
        @else
            <p>No jobs available at the moment.</p>
        @endif
    </div>
@endsection
