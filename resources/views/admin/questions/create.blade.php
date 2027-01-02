<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Add Question</h1>

        @if ($errors->any())
            <div class="mb-4 text-red-600">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.questions.store') }}" class="bg-white rounded-lg shadow p-6 space-y-4">
            @csrf

            <label class="block">Subject
                <select name="subject" class="block w-full rounded-md border-gray-300" required>
                    @foreach (['OOP', 'DSA', 'PF'] as $subject)
                        <option value="{{ $subject }}" @selected(old('subject') === $subject)>{{ $subject }}</option>
                    @endforeach
                </select>
            </label>

            <label class="block">Topic
                <input name="topic" value="{{ old('topic') }}" class="block w-full rounded-md border-gray-300" required>
            </label>

            <label class="block">Question
                <textarea name="question_text" class="block w-full rounded-md border-gray-300" required>{{ old('question_text') }}</textarea>
            </label>

            @foreach (['a', 'b', 'c', 'd'] as $letter)
                <label class="block">Option {{ strtoupper($letter) }}
                    <input name="option_{{ $letter }}" value="{{ old('option_'.$letter) }}" class="block w-full rounded-md border-gray-300" required>
                </label>
            @endforeach

            <label class="block">Correct option
                <select name="correct_option" class="block w-full rounded-md border-gray-300" required>
                    @foreach (['A', 'B', 'C', 'D'] as $option)
                        <option value="{{ $option }}" @selected(old('correct_option') === $option)>{{ $option }}</option>
                    @endforeach
                </select>
            </label>

            <label class="block">Difficulty (800 to 1250)
                <input type="number" name="difficulty" min="800" max="1250" value="{{ old('difficulty', 1000) }}" class="block w-full rounded-md border-gray-300" required>
            </label>

            <label class="block">Explanation
                <textarea name="explanation" class="block w-full rounded-md border-gray-300">{{ old('explanation') }}</textarea>
            </label>

            <x-primary-button>Save question</x-primary-button>
        </form>
    </div>
</x-app-layout>