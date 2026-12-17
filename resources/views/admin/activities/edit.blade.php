<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Activity') }}: {{ $activity->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div
                class="bg-white dark:bg-gray-800 overflow-hidden shadow-2xl sm:rounded-2xl border border-gray-100 dark:border-gray-700">
                <div class="p-8">
                    <form action="{{ route('admin.activities.update', $activity->id) }}" method="POST"
                        class="space-y-6">
                        @csrf
                        @method('PATCH')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Activity
                                    Title</label>
                                <input type="text" name="title" value="{{ $activity->title }}" required maxlength="255"
                                    class="w-full rounded-xl border-gray-200 dark:border-gray-700 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:bg-gray-900 dark:text-white px-4 py-3 transition-all">
                                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Activity
                                    Type</label>
                                <select name="type" required
                                    class="w-full rounded-xl border-gray-200 dark:border-gray-700 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:bg-gray-900 dark:text-white px-4 py-3 transition-all">
                                    <option value="video" {{ $activity->type == 'video' ? 'selected' : '' }}>Video</option>
                                    <option value="game" {{ $activity->type == 'game' ? 'selected' : '' }}>Game</option>
                                    <option value="quiz" {{ $activity->type == 'quiz' ? 'selected' : '' }}>Quiz</option>
                                </select>
                                @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Condition
                                    Focus</label>
                                <select name="condition_focus" required
                                    class="w-full rounded-xl border-gray-200 dark:border-gray-700 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:bg-gray-900 dark:text-white px-4 py-3 transition-all">
                                    <option value="ADHD" {{ $activity->condition_focus == 'ADHD' ? 'selected' : '' }}>ADHD</option>
                                    <option value="OCD" {{ $activity->condition_focus == 'OCD' ? 'selected' : '' }}>OCD</option>
                                    <option value="All" {{ $activity->condition_focus == 'All' ? 'selected' : '' }}>Both (All)</option>
                                </select>
                                @error('condition_focus') <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Difficulty
                                    Level</label>
                                <select name="difficulty_level" required
                                    class="w-full rounded-xl border-gray-200 dark:border-gray-700 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:bg-gray-900 dark:text-white px-4 py-3 transition-all">
                                    <option value="1" {{ $activity->difficulty_level == 1 ? 'selected' : '' }}>Easy</option>
                                    <option value="2" {{ $activity->difficulty_level == 2 ? 'selected' : '' }}>Medium</option>
                                    <option value="3" {{ $activity->difficulty_level == 3 ? 'selected' : '' }}>Hard</option>
                                </select>
                                @error('difficulty_level') <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Points
                                    Reward</label>
                                <input type="number" name="points_reward" value="{{ $activity->points_reward }}"
                                    required min="0"
                                    class="w-full rounded-xl border-gray-200 dark:border-gray-700 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:bg-gray-900 dark:text-white px-4 py-3 transition-all">
                                @error('points_reward') <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Content
                                    URL</label>
                                <input type="url" name="content_url" value="{{ $activity->content_url }}" required
                                    class="w-full rounded-xl border-gray-200 dark:border-gray-700 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:bg-gray-900 dark:text-white px-4 py-3 transition-all">
                                @error('content_url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label
                                    class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Description</label>
                                <textarea name="description" required rows="4"
                                    class="w-full rounded-xl border-gray-200 dark:border-gray-700 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:bg-gray-900 dark:text-white px-4 py-3 transition-all">{{ $activity->description }}</textarea>
                                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="pt-6 border-t dark:border-gray-700 flex justify-end gap-3">
                            <a href="{{ route('admin.activities.index') }}"
                                class="px-6 py-3 text-sm font-bold text-gray-500 hover:text-gray-700 transition">Cancel</a>
                            <button type="submit"
                                class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold shadow-lg shadow-indigo-200 dark:shadow-none transition-all transform hover:-translate-y-1">
                                Update Activity
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>