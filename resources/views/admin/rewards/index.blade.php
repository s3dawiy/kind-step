<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Rewards Store Management') }}
            </h2>
            <a href="{{ route('admin.rewards.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg text-sm transition-colors">
                + Add New Reward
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
                    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
                        @forelse($rewards as $reward)
                            <div class="bg-white dark:bg-gray-700 rounded-2xl shadow-md overflow-hidden border border-gray-100 dark:border-gray-600 flex flex-col items-center p-6 text-center">
                                <div class="w-16 h-16 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-500 rounded-full flex items-center justify-center mb-4">
                                    <i data-lucide="{{ $reward->icon }}" class="w-8 h-8"></i>
                                </div>
                                
                                <h3 class="font-bold text-lg text-gray-900 dark:text-white mb-1">{{ $reward->title }}</h3>
                                <p class="text-xs text-gray-500 mb-3 min-h-[32px]">{{ $reward->description }}</p>
                                
                                <div class="flex gap-2 text-xs font-bold mb-4">
                                    <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded">{{ ucfirst($reward->type) }}</span>
                                    <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded flex items-center gap-1">
                                        <i data-lucide="star" class="w-3 h-3 fill-current"></i> {{ $reward->points_cost }}
                                    </span>
                                </div>
                                
                                <div class="mt-auto w-full flex gap-2 border-t dark:border-gray-600 pt-4">
                                    <a href="{{ route('admin.rewards.edit', $reward) }}" class="flex-1 text-center bg-gray-100 dark:bg-gray-600 text-gray-700 dark:text-white py-2 rounded-lg text-sm font-bold hover:bg-gray-200 transition">Edit</a>
                                    <form action="{{ route('admin.rewards.destroy', $reward) }}" method="POST" onsubmit="return confirm('Delete this reward?')" class="flex-1">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="w-full text-center bg-red-50 text-red-600 py-2 rounded-lg text-sm font-bold hover:bg-red-100 transition">Delete</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full text-center py-12 text-gray-500">
                                <i data-lucide="gift" class="w-16 h-16 mx-auto mb-4 text-gray-300"></i>
                                <p>No rewards available in the store.</p>
                            </div>
                        @endforelse
                    </div>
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
