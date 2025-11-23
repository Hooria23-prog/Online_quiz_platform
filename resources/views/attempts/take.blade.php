<x-app-layout>
<h2>{{ $quiz->title }}</h2>
<form method="POST" action="{{ route('attempts.submit',$attempt) }}">
@csrf
@foreach($quiz->questions as $q)
<p><b>{{ $q->text }}</b></p>
@foreach($q->options as $opt)
<label><input type="radio" name="question_{{ $q->id }}" value="{{ $opt->id }}"> {{ $opt->text }}</label><br>
@endforeach
@endforeach
<button type="submit">Submit Quiz</button>
</form>
</x-app-layout>