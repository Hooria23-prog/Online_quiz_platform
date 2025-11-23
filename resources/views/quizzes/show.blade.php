<x-app-layout>
<h1>{{ $quiz->title }}</h1>
<p>{{ $quiz->description }}</p>
<form method="POST" action="{{ route('attempts.start',$quiz) }}">
@csrf
<button type="submit">Start Quiz</button>
</form>
</x-app-layout>