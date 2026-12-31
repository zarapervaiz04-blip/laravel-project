<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Questions
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">

                @if (session('success'))
                    <p class="mb-4 text-green-700">{{ session('success') }}</p>
                @endif

                <a href="{{ route('admin.questions.create') }}" class="inline-block mb-4 px-4 py-2 bg-gray-800 text-white rounded-md">
                    Add Question
                </a>

                <table class="min-w-full border border-gray-300">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="border px-4 py-2 text-left">ID</th>
                            <th class="border px-4 py-2 text-left">Subject</th>
                            <th class="border px-4 py-2 text-left">Topic</th>
                            <th class="border px-4 py-2 text-left">Question</th>
                            <th class="border px-4 py-2 text-left">Answer</th>
                            <th class="border px-4 py-2 text-left">Difficulty</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($questions as $question)
                            <tr>
                                <td class="border px-4 py-2">{{ $question->id }}</td>
                                <td class="border px-4 py-2">{{ $question->subject }}</td>
                                <td class="border px-4 py-2">{{ $question->topic }}</td>
                                <td class="border px-4 py-2">{{ \Illuminate\Support\Str::limit($question->question_text, 60) }}</td>
                                <td class="border px-4 py-2">{{ $question->correct_option }}</td>
                                <td class="border px-4 py-2">{{ $question->difficulty }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="border px-4 py-2 text-center text-gray-500">No questions yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
