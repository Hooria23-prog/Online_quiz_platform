<x-app-layout>
    <div class="max-w-2xl mx-auto bg-white shadow-md rounded-lg p-6 mt-6">
        <h2 class="text-2xl font-semibold mb-4">Create a New Quiz</h2>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('quiz.store') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700">Quiz Title</label>
                <input type="text" name="title" class="w-full border rounded p-2" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Description</label>
                <textarea name="description" class="w-full border rounded p-2"></textarea>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Time Limit (in minutes)</label>
                <input type="number" name="time_limit_minutes" class="w-full border rounded p-2">
            </div>

            <div class="mb-4 flex items-center">
                <input type="checkbox" name="published" id="published" class="mr-2">
                <label for="published">Publish this quiz</label>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Save Quiz
            </button>
        </form>
    </div>
</x-app-layout>
