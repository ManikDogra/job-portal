@extends('layout')

@section('title', 'Admin Dashboard')

@section('content')
    <h1>Admin Dashboard</h1>

    <div class="stats">
        <div class="stat-box">
            <div class="stat-number">{{ $totalUsers }}</div>
            <div class="stat-label">Total Users</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">{{ $totalJobs }}</div>
            <div class="stat-label">Total Jobs</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">{{ $totalApplications }}</div>
            <div class="stat-label">Total Applications</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">{{ $pendingApplications }}</div>
            <div class="stat-label">Pending Applications</div>
        </div>
    </div>

    <div class="card">
        <h2>System Overview</h2>
        <ul style="line-height: 1.8;">
            <li>Active Users: <strong>{{ \App\Models\User::count() }}</strong></li>
            <li>Active Jobs: <strong>{{ \App\Models\Job::where('status', 'open')->count() }}</strong></li>
            <li>Closed Jobs: <strong>{{ \App\Models\Job::where('status', 'closed')->count() }}</strong></li>
            <li>Accepted Applications: <strong>{{ \App\Models\Application::where('status', 'accepted')->count() }}</strong></li>
            <li>Rejected Applications: <strong>{{ \App\Models\Application::where('status', 'rejected')->count() }}</strong></li>
        </ul>
    </div>
@endsection
