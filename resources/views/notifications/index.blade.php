<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Notifications') }}
            </h2>
            <form action="{{ route('notifications.read-all') }}" method="POST">
                @csrf
                <button type="submit" class="text-sm text-indigo-600 hover:text-indigo-800 font-bold">
                    {{ __('Mark all as read') }}
                </button>
            </form>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="space-y-4">
                @forelse($notifications as $notification)
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl p-6 border-l-4 {{ $notification->read_at ? 'border-gray-200' : 'border-indigo-500' }} flex justify-between items-center">
                        <div class="flex gap-4 items-center">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center {{ $notification->read_at ? 'bg-gray-100 text-gray-400' : 'bg-indigo-100 text-indigo-600' }}">
                                <i data-lucide="bell" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900 dark:text-white">{{ $notification->payload['title'] ?? 'New Notification' }}</p>
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ $notification->payload['message'] ?? '' }}</p>
                                <p class="text-xs text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        
                        @unless($notification->read_at)
                            <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-gray-600 p-2 rounded-full transition" title="Mark as read">
                                    <i data-lucide="check" class="w-4 h-4"></i>
                                </button>
                            </form>
                        @endunless
                    </div>
                @empty
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl p-12 text-center">
                        <i data-lucide="bell-off" class="w-12 h-12 text-gray-400 mx-auto mb-4"></i>
                        <p class="text-gray-500">{{ __('No notifications found.') }}</p>
                    </div>
                @endforelse

                <div class="mt-4">
                    {{ $notifications->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
