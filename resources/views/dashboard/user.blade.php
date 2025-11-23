@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="text-primary font-weight-bold">Welcome, {{ Auth::user()->name }} 👋</h1>
        <p class="text-muted">Your learning journey begins here.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-4 mb-4">
            <div class="card shadow border-left-primary h-100 text-center">
                <div class="card-body">
                    <i class="fas fa-book fa-2x text-primary mb-3"></i>
                    <h5 class="card-title">My Quizzes</h5>
                    <a href="{{ route('quizzes.index') }}" class="btn btn-outline-primary btn-sm">Start Quiz</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow border-left-success h-100 text-center">
                <div class="card-body">
                    <i class="fas fa-chart-line fa-2x text-success mb-3"></i>
                    <h5 class="card-title">My Results</h5>
                    <a href="#" class="btn btn-outline-success btn-sm">View Results</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
