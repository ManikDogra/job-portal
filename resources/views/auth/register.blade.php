@extends('layout')

@section('title', 'Register')

@section('content')
    <div class="card" style="max-width: 500px; margin: 0 auto;">
        <h1>Create an Account</h1>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" required autofocus autocomplete="name" value="{{ old('name') }}">
                @error('name') <span style="color: red; font-size: 0.9rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required autocomplete="email" value="{{ old('email') }}">
                @error('email') <span style="color: red; font-size: 0.9rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="role">I am a...</label>
                <select id="role" name="role" required>
                    <option value="">Select Role</option>
                    <option value="applicant" {{ old('role') == 'applicant' ? 'selected' : '' }}>Job Applicant</option>
                    <option value="employer" {{ old('role') == 'employer' ? 'selected' : '' }}>Employer</option>
                </select>
                @error('role') <span style="color: red; font-size: 0.9rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required autocomplete="new-password">
                @error('password') <span style="color: red; font-size: 0.9rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
                @error('password_confirmation') <span style="color: red; font-size: 0.9rem;">{{ $message }}</span> @enderror
            </div>

            <div style="margin-bottom: 1rem;">
                <button type="submit" class="btn btn-success">Register</button>
            </div>

            <p>Already have an account? <a href="{{ route('login') }}">Login here</a></p>
        </form>
    </div>
@endsection
