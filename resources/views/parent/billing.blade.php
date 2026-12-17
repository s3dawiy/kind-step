<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Billing Details & History') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-gray-900 dark:text-gray-100">
                    <h3 class="text-2xl font-bold mb-4">Manual Payment Methods</h3>
                    <div class="flex flex-col md:flex-row items-center justify-between p-4 border border-blue-200 dark:border-blue-800 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                        <div class="flex items-center gap-4 mb-4 md:mb-0">
                            <div class="text-3xl">📱</div>
                            <div>
                                <p class="font-bold text-gray-800 dark:text-white">Vodafone Cash / InstaPay</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Your selected manual payment configuration</p>
                            </div>
                        </div>
                        <a href="{{ route('parent.payment.checkoutAll') }}" class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-bold text-sm transition text-center">
                            Submit New Transfer
                        </a>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-gray-900 dark:text-gray-100">
                    <h3 class="text-2xl font-bold mb-4">Payment Requests</h3>
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b dark:border-gray-700">
                                <th class="py-2 text-gray-500">Date</th>
                                <th class="py-2 text-gray-500">Method & Sender</th>
                                <th class="py-2 text-gray-500">Amount</th>
                                <th class="py-2 text-gray-500">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($payments as $payment)
                                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                    <td class="py-4 text-sm">{{ $payment->created_at->format('M d, Y H:i') }}</td>
                                    <td class="py-4">
                                        <span class="font-bold text-gray-800 dark:text-gray-200">{{ strtoupper(str_replace('_', ' ', $payment->method)) }}</span><br>
                                        <span class="text-xs text-gray-500 font-mono">{{ $payment->sender_number }}</span>
                                    </td>
                                    <td class="py-4 font-bold">${{ $payment->amount }}</td>
                                    <td class="py-4">
                                        @if($payment->status === 'success')
                                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded font-bold text-xs">APPROVED</span>
                                        @elseif($payment->status === 'pending')
                                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded font-bold text-xs">PENDING REVIEW</span>
                                        @else
                                            <span class="px-2 py-1 bg-red-100 text-red-800 rounded font-bold text-xs">REJECTED</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-gray-500">No payment requests found yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-8 pt-6 border-t dark:border-gray-700">
                        <a href="{{ route('parent.dashboard') }}" class="text-indigo-600 hover:underline font-bold">← Back to Dashboard</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
