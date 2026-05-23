@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <main class="auth-page">
        <section class="auth-panel">
            <a href="{{ route('login') }}" class="brand" aria-label="Firebase auth home">
                <span class="brand-mark">L</span>
                <span>Laravel Auth</span>
            </a>
            <div class="auth-copy">
                <p>Create account</p>
                <h1>Create your Laravel account and start clean.</h1>
                <span>This page stores users in your Laravel database and signs them in automatically after registration.</span>
            </div>
        </section>

        <section class="auth-card-wrap" aria-label="Register form">
            <div class="auth-card">
                <h2>Register</h2>
                <p class="muted">Create your account with an email and password.</p>

                <form method="POST" action="{{ route('register.store') }}" class="form-stack">
                    @csrf

                    <div class="form-field">
                        <label for="name">Full name</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required autofocus>
                        @error('name')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-field">
                        <label for="email">Email address</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
                        @error('email')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-field">
                        <label for="password">Password</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" minlength="6" required>
                        @error('password')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-field">
                        <label for="password_confirmation">Confirm password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="6" required>
                    </div>
                    <button type="submit" class="primary-button">Create account</button>
                </form>

                <p class="form-footer">
                    Already registered?
                    <a href="{{ route('login') }}">Login</a>
                </p>
            </div>
        </section>
    </main>
@endsection
