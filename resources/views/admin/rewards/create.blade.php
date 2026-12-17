<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Add New Reward') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('admin.rewards.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1 dark:text-gray-300">Reward Title</label>
                            <input type="text" name="title" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600" placeholder="e.g. Super Hero Cape">
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1 dark:text-gray-300">Description</label>
                            <textarea name="description" rows="3" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600" placeholder="Unlock a cool cape for your avatar."></textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium mb-1 dark:text-gray-300">Points Cost</label>
                                <input type="number" name="points_cost" required min="1" class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600" placeholder="e.g. 500">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium mb-1 dark:text-gray-300">Reward Type</label>
                                <select name="type" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600">
                                    <option value="digital">Digital (Avatar items, wallpapers)</option>
                                    <option value="badge">Badge (Achievements)</option>
                                    <option value="physical">Physical (Real world toy, requires parent)</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-medium mb-1 dark:text-gray-300">Lucide Icon Name</label>
                            <input type="text" name="icon" required value="gift" class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600" placeholder="award, star, gift, gamecode...">
                            <p class="text-xs text-gray-500 mt-1">Visit lucide.dev/icons for names.</p>
                        </div>

                        <div class="flex items-center gap-4 mt-8">
                            <a href="{{ route('admin.rewards.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">Cancel</a>
                            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white font-bold rounded-lg hover:bg-indigo-700 w-full md:w-auto">Add Reward to Store</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
