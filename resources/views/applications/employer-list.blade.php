@extends('layout')

@section('title', 'Job Applications')

@section('content')
    <h1>Applications for Your Jobs</h1>

    @if($applications->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Applicant Name</th>
                    <th>Job Title</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Applied Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($applications as $app)
                    <tr>
                        <td><strong>{{ $app->user->name }}</strong></td>
                        <td>{{ $app->job->title }}</td>
                        <td>{{ $app->user->email }}</td>
                        <td>
                            @if($app->status === 'pending')
                                <span class="badge badge-warning">Pending</span>
                            @elseif($app->status === 'accepted')
                                <span class="badge badge-success">Accepted</span>
                            @else
                                <span class="badge badge-danger">Rejected</span>
                            @endif
                        </td>
                        <td>{{ $app->created_at->format('M d, Y') }}</td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('applicant.applications.create', $app->job) }}" class="btn btn-primary" style="font-size: 0.9rem; padding: 0.4rem 0.8rem;">View Resume</a>
                                @if($app->status === 'pending')
                                    <form method="POST" action="{{ route('employer.applications.accept', $app) }}" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-success" style="font-size: 0.9rem; padding: 0.4rem 0.8rem;">Accept</button>
                                    </form>
                                    <form method="POST" action="{{ route('employer.applications.reject', $app) }}" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-danger" style="font-size: 0.9rem; padding: 0.4rem 0.8rem;">Reject</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination">
            {{ $applications->links() }}
        </div>
    @else
        <div class="card">
            <p>No applications yet.</p>
        </div>
    @endif
@endsection
