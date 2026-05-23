@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <main class="dashboard-shell">
        <header class="topbar">
            <div>
                <p class="muted">Laravel dashboard</p>
                <h1>Welcome, {{ auth()->user()->name }}</h1>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="ghost-button">Logout</button>
            </form>
        </header>

        <section class="dashboard-grid" aria-label="Dashboard metrics">
            <article class="metric-card">
                <span>Account status</span>
                <strong>Active</strong>
            </article>
            <article class="metric-card">
                <span>Email</span>
                <strong>{{ auth()->user()->email }}</strong>
            </article>
            <article class="metric-card">
                <span>Laravel session</span>
                <strong>Ready</strong>
            </article>
        </section>

        <section class="dashboard-card">
            <h2>Base Layout</h2>
            <p>This dashboard is a simple protected screen for Laravel auth. Add your app widgets, API data, and navigation here after login and registration are working.</p>
        </section>
    </main>
@endsection
