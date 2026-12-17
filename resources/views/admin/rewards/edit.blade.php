<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Reward:') }} {{ $reward->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('admin.rewards.update', $reward->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1 dark:text-gray-300">Reward Title</label>
                            <input type="text" name="title" value="{{ $reward->title }}" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600">
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1 dark:text-gray-300">Description</label>
                            <textarea name="description" rows="3" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600">{{ $reward->description }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium mb-1 dark:text-gray-300">Points Cost</label>
                                <input type="number" name="points_cost" value="{{ $reward->points_cost }}" required min="1" class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium mb-1 dark:text-gray-300">Reward Type</label>
                                <select name="type" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600">
                                    <option value="digital" {{ $reward->type === 'digital' ? 'selected' : '' }}>Digital</option>
                                    <option value="badge" {{ $reward->type === 'badge' ? 'selected' : '' }}>Badge</option>
                                    <option value="physical" {{ $reward->type === 'physical' ? 'selected' : '' }}>Physical</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-medium mb-1 dark:text-gray-300">Lucide Icon Name</label>
                            <div class="flex gap-2">
                                <div class="w-12 h-12 bg-gray-100 dark:bg-gray-900 rounded flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="{{ $reward->icon }}" class="w-6 h-6 text-gray-600 dark:text-gray-400"></i>
                                </div>
                                <input type="text" name="icon" value="{{ $reward->icon }}" required class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600">
                            </div>
                        </div>

                        <div class="flex items-center gap-4 mt-8">
                            <a href="{{ route('admin.rewards.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">Cancel</a>
                            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white font-bold rounded-lg hover:bg-indigo-700 w-full md:w-auto">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
</x-app-layout>
