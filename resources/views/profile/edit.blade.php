@extends('layout')

@section('title', 'Edit Profile')

@section('content')
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <h1>Edit Profile</h1>

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" required value="{{ old('name', auth()->user()->name) }}">
                @error('name') <span style="color: red; font-size: 0.9rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required value="{{ old('email', auth()->user()->email) }}">
                @error('email') <span style="color: red; font-size: 0.9rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="phone">Phone (Optional)</label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone', auth()->user()->phone) }}">
                @error('phone') <span style="color: red; font-size: 0.9rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="bio">Bio (Optional)</label>
                <textarea id="bio" name="bio" placeholder="Tell us about yourself...">{{ old('bio', auth()->user()->bio) }}</textarea>
                @error('bio') <span style="color: red; font-size: 0.9rem;">{{ $message }}</span> @enderror
            </div>

            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-success">Update Profile</button>
                <a href="{{ route('profile.show') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
