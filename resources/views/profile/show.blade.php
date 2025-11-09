@extends('layout')

@section('title', 'My Profile')

@section('content')
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <h1>My Profile</h1>

        <div style="margin-bottom: 1.5rem;">
            <div style="margin-bottom: 1rem;">
                <strong>Name:</strong> {{ auth()->user()->name }}
            </div>
            <div style="margin-bottom: 1rem;">
                <strong>Email:</strong> {{ auth()->user()->email }}
            </div>
            <div style="margin-bottom: 1rem;">
                <strong>Role:</strong> <span class="badge badge-primary">{{ ucfirst(auth()->user()->role) }}</span>
            </div>
            @if(auth()->user()->phone)
                <div style="margin-bottom: 1rem;">
                    <strong>Phone:</strong> {{ auth()->user()->phone }}
                </div>
            @endif
            @if(auth()->user()->bio)
                <div style="margin-bottom: 1rem;">
                    <strong>Bio:</strong> {{ auth()->user()->bio }}
                </div>
            @endif
        </div>

        <a href="{{ route('profile.edit') }}" class="btn btn-primary">Edit Profile</a>
    </div>
@endsection
