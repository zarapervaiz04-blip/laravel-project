<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Student Page
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">
                <p class="text-lg">Welcome, {{ Auth::user()->name }}!</p>
                <p class="mt-2">This is the student page. Quizzes will appear here later.</p>
            </div>
        </div>
    </div>
</x-app-layout>
