<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Pending Manual Payments') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    @if(session('success'))
                        <div class="mb-6 p-4 bg-green-50 text-green-700 rounded-lg font-bold">
                            ✅ {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="mb-6 p-4 bg-red-50 text-red-700 rounded-lg font-bold">
                            ❌ {{ session('error') }}
                        </div>
                    @endif

                    @if($payments->isEmpty())
                        <div class="text-center py-12 text-gray-500">
                            No pending payments to review.
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b-2 border-gray-200 dark:border-gray-700 text-sm">
                                        <th class="p-4">Date</th>
                                        <th class="p-4">Parent</th>
                                        <th class="p-4">Children/Target</th>
                                        <th class="p-4">Method & Sender</th>
                                        <th class="p-4 text-center">Amount</th>
                                        <th class="p-4 text-center">Receipt</th>
                                        <th class="p-4 text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($payments as $payment)
                                        <tr class="border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                            <td class="p-4 text-sm">{{ $payment->created_at->format('M d, Y H:i') }}</td>
                                            <td class="p-4">
                                                <p class="font-bold border-b border-dashed pb-1">{{ $payment->parent->name ?? 'Unknown' }}</p>
                                                <p class="text-xs text-gray-500">{{ $payment->parent->email ?? '' }}</p>
                                            </td>
                                            <td class="p-4">
                                                @if($payment->target_type === 'all')
                                                    <span class="px-2 py-1 bg-purple-100 text-purple-800 text-xs font-bold rounded">ALL CHILDREN</span>
                                                @else
                                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs font-bold rounded">{{ $payment->child->name ?? 'Unknown' }}</span>
                                                @endif
                                            </td>
                                            <td class="p-4">
                                                <span class="px-2 py-1 bg-gray-100 text-gray-800 text-xs font-bold rounded">{{ strtoupper(str_replace('_', ' ', $payment->method)) }}</span><br>
                                                <span class="text-sm font-mono mt-1 inline-block text-indigo-600 bg-indigo-50 px-1 rounded">{{ $payment->sender_number }}</span>
                                            </td>
                                            <td class="p-4 text-center font-bold text-lg text-green-600">
                                                ${{ $payment->amount }}
                                            </td>
                                            <td class="p-4 text-center">
                                                @if($payment->receipt_path)
                                                    <a href="{{ asset('storage/' . $payment->receipt_path) }}" target="_blank" class="text-blue-500 hover:underline">
                                                        <img src="{{ asset('storage/' . $payment->receipt_path) }}" alt="Receipt" class="w-16 h-16 object-cover rounded shadow inline cursor-pointer">
                                                    </a>
                                                @else
                                                    <span class="text-gray-400 text-xs">No file</span>
                                                @endif
                                            </td>
                                            <td class="p-4 text-center">
                                                <div class="flex flex-col gap-2">
                                                    <form action="{{ route('admin.payments.approve', $payment->id) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="w-full px-3 py-1 bg-green-500 hover:bg-green-600 text-white rounded font-bold text-sm" onclick="return confirm('Approve payment and activate subscription?')">
                                                            Approve
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('admin.payments.reject', $payment->id) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="w-full px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded font-bold text-sm" onclick="return confirm('Are you sure you want to reject this payment?')">
                                                            Reject
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
