<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Messages') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex flex-col md:flex-row gap-6">
                        {{-- Conversations List --}}
                        <div class="w-full md:w-1/3 border-r dark:border-gray-700 pr-0 md:pr-6">
                            <h3 class="font-bold text-lg mb-4">{{ __('Conversations') }}</h3>
                            <div class="space-y-4">
                                @forelse($conversations as $conversation)
                                    <a href="{{ route('messages.show', $conversation->id) }}" class="block p-4 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 transition shadow-sm border border-gray-100 dark:border-gray-600">
                                        <div class="flex justify-between items-start">
                                            <span class="font-semibold">{{ $conversation->subject }}</span>
                                            <span class="text-xs text-gray-500">{{ $conversation->messages->first()->created_at->diffForHumans() }}</span>
                                        </div>
                                        <p class="text-sm text-gray-600 dark:text-gray-400 truncate mt-1">
                                            {{ $conversation->messages->first()->body }}
                                        </p>
                                    </a>
                                @empty
                                    <p class="text-gray-500 italic">{{ __('No conversations yet.') }}</p>
                                @endforelse
                            </div>
                        </div>

                        {{-- Default Content (shown when no conversation selected) --}}
                        <div class="w-full md:w-2/3 flex items-center justify-center min-h-[300px] bg-gray-50 dark:bg-gray-900/50 rounded-xl border-2 border-dashed border-gray-200 dark:border-gray-700">
                            <div class="text-center">
                                <i data-lucide="message-square" class="w-12 h-12 text-gray-400 mx-auto mb-4"></i>
                                <p class="text-gray-500">{{ __('Select a conversation to start messaging.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
