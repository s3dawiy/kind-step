<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('My Quizzes') }}
            </h2>
            <a href="{{ route('doctor.quizzes.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg text-sm transition-colors">
                + Create New Quiz
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse($quizzes as $quiz)
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-6 border border-gray-100 dark:border-gray-600 flex flex-col">
                                <h3 class="font-bold text-lg mb-2 text-indigo-900 dark:text-indigo-300">{{ $quiz->title }}</h3>
                                <p class="text-sm text-gray-500 mb-4">{{ $quiz->questions_count }} Questions</p>
                                
                                <div class="mt-auto flex gap-2">
                                    <a href="{{ route('doctor.quizzes.show', $quiz) }}" class="flex-1 text-center bg-indigo-100 text-indigo-700 py-2 rounded-lg text-sm font-bold hover:bg-indigo-200">Manage</a>
                                    <a href="{{ route('doctor.quizzes.edit', $quiz) }}" class="flex-1 text-center bg-gray-200 text-gray-700 py-2 rounded-lg text-sm font-bold hover:bg-gray-300 dark:bg-gray-600 dark:text-gray-200">Edit</a>
                                    <form action="{{ route('doctor.quizzes.destroy', $quiz) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-4 py-2 bg-red-100 text-red-600 rounded-lg font-bold hover:bg-red-200">X</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full text-center py-12 text-gray-500">
                                <p>You haven't created any quizzes yet.</p>
                                <a href="{{ route('doctor.quizzes.create') }}" class="text-indigo-600 hover:underline mt-2 inline-block">Create your first quiz</a>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
