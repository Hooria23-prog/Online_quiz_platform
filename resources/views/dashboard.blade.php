@extends('layouts.app')

@section('content')
<style>
/* Minimal dashboard styles for ready use */
body { font-family: 'Nunito', sans-serif; background-color: #f4f6f9; margin: 0; }
.wrapper { display: flex; min-height: 100vh; }
.sidebar { width: 240px; background-color: #343a40; color: #fff; flex-shrink: 0; display: flex; flex-direction: column; position: fixed; height: 100%; }
.sidebar h4 { padding: 20px; margin: 0; border-bottom: 1px solid #495057; }
.sidebar a { padding: 15px 20px; display: block; color: #adb5bd; text-decoration: none; border-bottom: 1px solid #495057; }
.sidebar a:hover { background-color: #495057; color: #fff; }
.sidebar .mt-auto a { border-bottom: none; }
.main-content { margin-left: 240px; flex-grow: 1; display: flex; flex-direction: column; }
.top-navbar { height: 56px; background-color: #fff; display: flex; align-items: center; padding: 0 20px; border-bottom: 1px solid #dee2e6; font-weight: 600; }
.content-area { padding: 20px; flex-grow: 1; overflow-y: auto; }
.stats-cards { display: flex; gap: 20px; flex-wrap: wrap; margin-bottom: 30px; }
.stats-card { flex: 1 1 200px; background-color: #fff; border-radius: 8px; padding: 20px; display: flex; flex-direction: column; justify-content: center; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: transform 0.2s; }
.stats-card:hover { transform: translateY(-5px); }
.stats-card .title { font-size: 0.9rem; color: #6c757d; margin-bottom: 10px; }
.stats-card .value { font-size: 2rem; font-weight: bold; color: #343a40; }
.quick-links { display: flex; gap: 20px; flex-wrap: wrap; margin-bottom: 30px; }
.quick-link-card { flex: 1 1 200px; background-color: #007bff; color: #fff; border-radius: 8px; text-align: center; padding: 20px; text-decoration: none; font-weight: 600; transition: background 0.3s; }
.quick-link-card:hover { background-color: #0056b3; }
.table-responsive { background-color: #fff; border-radius: 8px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
</style>

<div class="wrapper">
    <div class="sidebar">
        <h4>QuizMaster</h4>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('quizzes.index') }}">Quizzes</a>
        <a href="{{ route('users.index') }}">Users</a>
        <a href="{{ route('results.index') }}">Results</a>
        <a href="{{ route('settings') }}">Settings</a>
        <div class="mt-auto">
            <a href="{{ route('logout') }}">Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="top-navbar">Dashboard</div>
        <div class="content-area">
            <div class="stats-cards">
                <div class="stats-card"><div class="title">Total Quizzes</div><div class="value">{{ $totalQuizzes ?? 0 }}</div></div>
                <div class="stats-card"><div class="title">Total Users</div><div class="value">{{ $totalUsers ?? 0 }}</div></div>
                <div class="stats-card"><div class="title">Active Results</div><div class="value">{{ $activeResults ?? 0 }}</div></div>
                <div class="stats-card"><div class="title">Pending Reviews</div><div class="value">{{ $pendingReviews ?? 0 }}</div></div>
            </div>

            <div class="quick-links">
                <a href="{{ route('quizzes.create') }}" class="quick-link-card">Create Quiz</a>
                <a href="{{ route('users.create') }}" class="quick-link-card">Add User</a>
                <a href="{{ route('results.create') }}" class="quick-link-card">Add Result</a>
                <a href="{{ route('reports') }}" class="quick-link-card">View Reports</a>
            </div>

            <div class="table-responsive">
                <h6 class="mb-3">Latest Results</h6>
                <table class="table table-bordered table-hover mb-0">
                    <thead class="table-light">
                        <tr><th>User</th><th>Quiz</th><th>Score</th><th>Date</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @foreach($latestResults ?? [] as $result)
                        <tr>
                            <td>{{ $result->user->name ?? 'N/A' }}</td>
                            <td>{{ $result->quiz->title ?? 'N/A' }}</td>
                            <td>{{ $result->score ?? '-' }}</td>
                            <td>{{ $result->created_at ? $result->created_at->format('Y-m-d') : '-' }}</td>
                            <td>{{ $result->status ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection
