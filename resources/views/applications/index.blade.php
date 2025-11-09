@extends('layout')

@section('title', 'My Applications')

@section('content')
    <h1>My Job Applications</h1>

    @if($applications->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Job Title</th>
                    <th>Company</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Applied Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($applications as $app)
                    <tr>
                        <td><strong>{{ $app->job->title }}</strong></td>
                        <td>{{ $app->job->company }}</td>
                        <td>{{ $app->job->location }}</td>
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
                            <a href="{{ route('applicant.applications.create', $app->job) }}" class="btn btn-primary" style="font-size: 0.9rem; padding: 0.4rem 0.8rem;">View</a>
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
            <p>You haven't applied to any jobs yet. <a href="{{ route('jobs.index') }}">Browse jobs</a></p>
        </div>
    @endif
@endsection
