@extends('layouts.app')
@section('content')
<style>
    body {
        background: url('{{ asset('images/education-bg.jpg') }}') no-repeat center center fixed;
        background-size: cover;
        position: relative;
        min-height: 100vh;
        margin: 0;
        overflow-x: hidden;
    }

    body::before {
        content: "";
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.6);
        z-index: -1;
    }

    /* Main wrapper */
    .content-wrapper {
        color: #fff;
        text-shadow: 0 1px 3px rgba(0,0,0,0.6);
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 60px 20px;
        text-align: center;
    }

    /* Limit container width */
    .container {
        max-width: 1024px;
        margin: 0 auto;
    }

    .display-4 {
        font-size: 3rem;
        letter-spacing: 0.5px;
    }

    .lead {
        font-size: 1.25rem;
    }

    .btn-light, .btn-outline-light {
        background-color: rgba(255,255,255,0.2);
        border: 1px solid #fff;
        color: #fff;
        margin: 5px;
    }

    .btn-light:hover, .btn-outline-light:hover {
        background-color: #fff;
        color: #000;
    }

    /* Features Section Adjustments */
    .row.mt-5.g-4 {
        display: flex;
        justify-content: space-between; /* evenly spread */
        flex-wrap: nowrap; /* no wrap on desktop */
        gap: 20px;
    }

    .col-md-4 {
        flex: 1;          /* equal width */
        max-width: 300px; /* optional cap */
        display: flex;
        justify-content: center;
    }

    .card {
        height: 300px;          /* fixed height */
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        background: rgba(255, 255, 255, 0.12);
        color: #fff;
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255,255,255,0.2);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 20px rgba(255,255,255,0.15);
    }
</style>

<div class="content-wrapper">
    <div class="container">

        <!-- Hero Section -->
        <h1 class="display-4 fw-bold mb-3">
            Welcome to <span class="text-warning">QuizMaster</span>
        </h1>
        <p class="lead mb-5">Challenge yourself. Learn new things. Track your progress.</p>

        @guest
            <a href="{{ route('login') }}" class="btn btn-light btn-lg me-2 mb-2">
                <i class="fas fa-sign-in-alt me-1"></i> Login
            </a>
            <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg mb-2">
                <i class="fas fa-user-plus me-1"></i> Register
            </a>
        @endguest

        @auth
            <a href="{{ url('/login') }}" class="btn btn-outline-light btn-lg me-2 mb-2">Login</a>
            <a href="{{ url('/register') }}" class="btn btn-outline-light btn-lg mb-2">Register</a>
        @endauth

        <!-- Features Section -->
        <div class="row mt-5 g-4">
            <div class="col-md-4">
                <div class="card p-4 shadow-sm">
                    <i class="fas fa-brain fa-3x text-warning mb-3"></i>
                    <h5 class="fw-bold">Interactive Quizzes</h5>
                    <p>Engage with diverse quizzes to expand your knowledge and skills.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 shadow-sm">
                    <i class="fas fa-chart-line fa-3x text-success mb-3"></i>
                    <h5 class="fw-bold">Track Your Progress</h5>
                    <p>Analyze your scores and performance through detailed insights.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 shadow-sm">
                    <i class="fas fa-trophy fa-3x text-info mb-3"></i>
                    <h5 class="fw-bold">Earn Achievements</h5>
                    <p>Compete, achieve, and collect badges for your milestones!</p>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
