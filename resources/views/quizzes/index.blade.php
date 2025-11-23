@extends('layouts.app')

@section('content')
<div class="row">
    @foreach ($quizzes as $quiz)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <h5 class="card-title text-primary">{{ $quiz->title }}</h5>
                    <p class="card-text">{{ Str::limit($quiz->description, 100) }}</p>
                    <a href="{{ route('quizzes.show', $quiz->id) }}" class="btn btn-outline-primary btn-sm">Start Quiz</a>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
