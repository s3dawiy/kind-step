<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Quiz:') }} {{ $quiz->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('doctor.quizzes.update', $quiz->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1 dark:text-gray-300">Quiz Title</label>
                            <input type="text" name="title" value="{{ $quiz->title }}" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1 dark:text-gray-300">Description / Instructions</label>
                            <textarea name="description" rows="3" class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">{{ $quiz->activity->description ?? '' }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div>
                                <label class="block text-sm font-medium mb-1 dark:text-gray-300">Target Condition</label>
                                <select name="condition_focus" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                    <option value="All" {{ ($quiz->activity->condition_focus ?? '') == 'All' ? 'selected' : '' }}>All / General</option>
                                    <option value="ADHD" {{ ($quiz->activity->condition_focus ?? '') == 'ADHD' ? 'selected' : '' }}>ADHD</option>
                                    <option value="OCD" {{ ($quiz->activity->condition_focus ?? '') == 'OCD' ? 'selected' : '' }}>OCD</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium mb-1 dark:text-gray-300">Difficulty Level (1-5)</label>
                                <select name="difficulty_level" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                    @for($i=1; $i<=5; $i++)
                                        <option value="{{ $i }}" {{ ($quiz->activity->difficulty_level ?? 1) == $i ? 'selected' : '' }}>{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium mb-1 dark:text-gray-300">Points Reward (On Pass)</label>
                                <input type="number" name="points_reward" value="{{ $quiz->activity->points_reward ?? 10 }}" min="1" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            </div>
                        </div>

                        <div class="flex items-center gap-4 mt-8">
                            <a href="{{ route('doctor.quizzes.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">Cancel</a>
                            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white font-bold rounded-lg hover:bg-indigo-700">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
