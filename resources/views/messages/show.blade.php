<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight flex items-center gap-2">
            <a href="{{ route('messages.index') }}" class="text-indigo-600 hover:text-indigo-800"><i data-lucide="arrow-left"></i></a>
            {{ $conversation->subject }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    {{-- Messages Area --}}
                    <div class="space-y-4 mb-8 max-h-[500px] overflow-y-auto p-4 bg-gray-50 dark:bg-gray-900/50 rounded-xl" id="messages-container">
                        @foreach($conversation->messages as $message)
                            <div class="flex {{ $message->from_user_id === Auth::id() ? 'justify-end' : 'justify-start' }}">
                                <div class="max-w-[80%] rounded-2xl p-4 shadow-sm {{ $message->from_user_id === Auth::id() ? 'bg-indigo-600 text-white rounded-tr-none' : 'bg-white dark:bg-gray-700 dark:text-white rounded-tl-none border border-gray-100 dark:border-gray-600' }}">
                                    <p class="text-xs opacity-75 mb-1">{{ $message->sender->name }}</p>
                                    <p>{{ $message->body }}</p>
                                    <p class="text-[10px] opacity-60 text-right mt-1">{{ $message->created_at->format('H:i') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Reply Form --}}
                    <form action="{{ route('messages.store') }}" method="POST" class="flex gap-4">
                        @csrf
                        <input type="hidden" name="conversation_id" value="{{ $conversation->id }}">
                        <input type="hidden" name="to_user_id" value="{{ $conversation->messages->where('from_user_id', '!=', Auth::id())->first()->from_user_id ?? '' }}">
                        <input type="text" name="body" required placeholder="Type your message..." class="flex-1 rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white p-3 rounded-xl transition shadow-md">
                            <i data-lucide="send" class="w-5 h-5"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-scroll to bottom of messages
        const container = document.getElementById('messages-container');
        container.scrollTop = container.scrollHeight;
    </script>
</x-app-layout>
