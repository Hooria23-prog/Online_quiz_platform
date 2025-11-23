@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>{{ $quiz->title }}</h2>
        <form action="{{ route('quiz.submit') }}" method="POST">
            @csrf
            @foreach ($questions as $index => $question)
                <div class="card mb-3">
                    <div class="card-body">
                        <p><strong>Q{{ $index+1 }}: {{ $question->question_text }}</strong></p>
                        <div>
                            <label><input type="radio" name="answers[{{ $question->id }}]" value="a"> {{ $question->option_a }}</label><br>
                            <label><input type="radio" name="answers[{{ $question->id }}]" value="b"> {{ $question->option_b }}</label><br>
                            @if($question->option_c)
                                <label><input type="radio" name="answers[{{ $question->id }}]" value="c"> {{ $question->option_c }}</label><br>
                            @endif
                            @if($question->option_d)
                                <label><input type="radio" name="answers[{{ $question->id }}]" value="d"> {{ $question->option_d }}</label><br>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
            <button type="submit" class="btn btn-success">Submit Quiz</button>
        </form>
    </div>
</div>
@endsection