<x-app-layout>
<h1>Quiz Result</h1>
<p>Your Score: {{ $attempt->score }}</p>
<a href="{{ route('home') }}">Back to Quizzes</a>
</x-app-layout>