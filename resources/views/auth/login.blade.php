@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <main class="auth-page">
        <section class="auth-panel">
            <a href="{{ route('login') }}" class="brand" aria-label="Firebase auth home">
                <span class="brand-mark">L</span>
                <span>Laravel Auth</span>
            </a>
            <div class="auth-copy">
                <p>Welcome back</p>
                <h1>Sign in and continue to your dashboard.</h1>
                <span>Use Laravel's session authentication for a simple account flow with login, register, logout, and a protected dashboard.</span>
            </div>
        </section>

        <section class="auth-card-wrap" aria-label="Login form">
            <div class="auth-card">
                <h2>Login</h2>
                <p class="muted">Enter your email and password.</p>

                <form method="POST" action="{{ route('login.store') }}" class="form-stack">
                    @csrf

                    <div class="form-field">
                        <label for="email">Email address</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
                        @error('email')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-field">
                        <label for="password">Password</label>
                        <input id="password" name="password" type="password" autocomplete="current-password" required>
                        @error('password')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <label class="checkbox-field">
                        <input name="remember" type="checkbox" value="1" @checked(old('remember'))>
                        <span>Remember me</span>
                    </label>
                    <button type="submit" class="primary-button">Login</button>
                </form>

                @if (session('status'))
                    <div class="message is-visible is-success" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                <p class="form-footer">
                    Need an account?
                    <a href="{{ route('register') }}">Create one</a>
                </p>
            </div>
        </section>
    </main>
@endsection
