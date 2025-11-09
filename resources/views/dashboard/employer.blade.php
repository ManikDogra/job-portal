@extends('layout')

@section('title', 'Employer Dashboard')

@section('content')
    <h1>Employer Dashboard</h1>

    <div class="stats">
        <div class="stat-box">
            <div class="stat-number">{{ $totalJobs }}</div>
            <div class="stat-label">Jobs Posted</div>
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

    <div style="margin-bottom: 2rem;">
        <a href="{{ route('employer.jobs.create') }}" class="btn btn-primary">Post New Job</a>
        <a href="{{ route('employer.applications.index') }}" class="btn btn-secondary">View Applications</a>
    </div>

    <h2>Your Posted Jobs</h2>
    @if($jobs->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Job Title</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Applications</th>
                    <th>Posted Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jobs as $job)
                    <tr>
                        <td><strong>{{ $job->title }}</strong></td>
                        <td>{{ $job->location }}</td>
                        <td>
                            @if($job->status === 'open')
                                <span class="badge badge-success">Open</span>
                            @else
                                <span class="badge badge-danger">Closed</span>
                            @endif
                        </td>
                        <td>{{ $job->applications()->count() }}</td>
                        <td>{{ $job->created_at->format('M d, Y') }}</td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('jobs.show', $job) }}" class="btn btn-primary" style="font-size: 0.9rem; padding: 0.4rem 0.8rem;">View</a>
                                @if($job->status === 'open')
                                    <a href="{{ route('employer.jobs.edit', $job) }}" class="btn btn-primary" style="font-size: 0.9rem; padding: 0.4rem 0.8rem;">Edit</a>
                                    <form method="POST" action="{{ route('employer.jobs.close', $job) }}" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-secondary" style="font-size: 0.9rem; padding: 0.4rem 0.8rem;">Close</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('employer.jobs.destroy', $job) }}" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="font-size: 0.9rem; padding: 0.4rem 0.8rem;" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination">
            {{ $jobs->links() }}
        </div>
    @else
        <div class="card">
            <p>You haven't posted any jobs yet. <a href="{{ route('employer.jobs.create') }}">Post your first job</a></p>
        </div>
    @endif
@endsection
