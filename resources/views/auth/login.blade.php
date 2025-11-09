@extends('layout')

@section('title', 'Login')

@section('content')
    <div class="card" style="max-width: 500px; margin: 0 auto;">
        <h1>Login</h1>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required autofocus autocomplete="email" value="{{ old('email') }}">
                @error('email') <span style="color: red; font-size: 0.9rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">
                @error('password') <span style="color: red; font-size: 0.9rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label style="display: flex; align-items: center; font-weight: normal;">
                    <input type="checkbox" name="remember" style="width: auto; margin-right: 0.5rem;">
                    Remember me
                </label>
            </div>

            <div style="margin-bottom: 1rem;">
                <button type="submit" class="btn btn-success">Login</button>
            </div>

            <p>Don't have an account? <a href="{{ route('register') }}">Register here</a></p>
        </form>
    </div>
@endsection
