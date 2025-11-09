@extends('layout')

@section('title', 'Applicant Dashboard')

@section('content')
    <h1>My Dashboard</h1>

    <div class="stats">
        <div class="stat-box">
            <div class="stat-number">{{ $totalApplications }}</div>
            <div class="stat-label">Applications</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">{{ $acceptedApplications }}</div>
            <div class="stat-label">Accepted</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">{{ $rejectedApplications }}</div>
            <div class="stat-label">Rejected</div>
        </div>
    </div>

    <div style="margin-bottom: 2rem;">
        <a href="{{ route('jobs.index') }}" class="btn btn-primary">Browse Jobs</a>
        <a href="{{ route('applicant.applications.index') }}" class="btn btn-secondary">View Applications</a>
    </div>

    <h2>Recent Applications</h2>
    @if($applications->count() > 0)
        <div class="grid">
            @foreach($applications as $app)
                <div class="card">
                    <div class="job-title">{{ $app->job->title }}</div>
                    <div class="job-company">{{ $app->job->company }}</div>
                    <div class="job-location">{{ $app->job->location }}</div>
                    <div style="margin-top: 1rem;">
                        @if($app->status === 'pending')
                            <span class="badge badge-warning">Pending</span>
                        @elseif($app->status === 'accepted')
                            <span class="badge badge-success">Accepted ✓</span>
                        @else
                            <span class="badge badge-danger">Rejected ✗</span>
                        @endif
                    </div>
                    <p style="margin-top: 1rem; color: #7f8c8d; font-size: 0.9rem;">Applied: {{ $app->created_at->diffForHumans() }}</p>
                </div>
            @endforeach
        </div>
    @else
        <div class="card">
            <p>You haven't applied to any jobs yet. <a href="{{ route('jobs.index') }}">Start applying now!</a></p>
        </div>
    @endif
@endsection
