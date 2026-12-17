<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Parent Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-800">👨‍👩‍👧‍👦 My Children</h3>
                        <a href="{{ route('parent.child.create') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-lg transition shadow-md">
                            + Add Child
                        </a>
                    </div>

                    @if(session('success'))
                        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg flex items-center gap-3 shadow-sm">
                            <span class="text-xl">✅</span>
                            <span class="font-bold">{{ session('success') }}</span>
                        </div>
                    @endif

                    @if($children->isEmpty())
                        <div class="text-center py-12 bg-gray-50 rounded-xl border-2 border-dashed border-gray-300">
                            <p class="text-gray-500 mb-4">You haven't added any children yet.</p>
                            <a href="{{ route('parent.child.create') }}" class="text-indigo-600 font-bold hover:underline">Register your first child</a>
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($children as $child)
                                <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 hover:shadow-xl transition relative">
                                    <div class="absolute top-4 right-4 text-gray-400 hover:text-indigo-600 cursor-pointer">
                                        <a href="{{ route('parent.child.edit', $child->id) }}" title="Edit Child Details">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                              <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                            </svg>
                                        </a>
                                    </div>
                                    <div class="flex items-center gap-4 mb-4">
                                        <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center text-2xl">
                                            👶
                                        </div>
                                        <div>
                                            <h4 class="text-lg font-bold text-gray-900 pr-6">{{ $child->name }}</h4>
                                            <p class="text-sm text-gray-500">Username: <span class="font-mono bg-gray-100 px-1 rounded">{{ $child->username }}</span></p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex justify-between items-center text-sm text-gray-600 mb-4">
                                        <span>Points: <strong>{{ $child->points }}</strong> 🏆</span>
                                        <span>Condition: <span class="px-2 py-0.5 bg-yellow-100 text-yellow-800 rounded-full text-xs font-bold">{{ $child->condition }}</span></span>
                                    </div>

                                    @if(!$child->is_approved_by_doctor)
                                        @if($child->rejection_reason)
                                            <div class="mb-4 p-3 bg-red-50 border border-red-100 rounded-lg">
                                                <p class="text-xs text-red-600 font-bold mb-1">❌ Request Rejected</p>
                                                <p class="text-xs text-red-500 italic">"{{ $child->rejection_reason }}"</p>
                                                <div class="mt-2 text-right">
                                                    <a href="{{ route('parent.child.edit', $child->id) }}" class="text-xs text-indigo-600 hover:underline font-bold">Try another doctor →</a>
                                                </div>
                                            </div>
                                        @else
                                            <div class="mb-4 p-3 bg-yellow-50 border border-yellow-100 rounded-lg">
                                                <p class="text-xs text-yellow-700 font-bold italic">⏳ Waiting for doctor's approval...</p>
                                            </div>
                                        @endif
                                    @else
                                        <div class="mb-4 p-3 bg-green-50 border border-green-100 rounded-lg flex justify-between items-center">
                                            <p class="text-xs text-green-700 font-bold italic">✅ Verified Patient</p>
                                            <span class="text-[10px] text-green-600 uppercase font-bold">{{ $child->payment_status }}</span>
                                        </div>
                                        @if($child->payment_status === 'unpaid')
                                            <a href="{{ route('parent.checkout', ['child_id' => $child->id]) }}" class="block w-full mb-4 py-2 text-center bg-green-600 hover:bg-green-700 text-white font-bold rounded-lg transition shadow-sm text-xs">
                                                💳 Unlock Premium Access
                                            </a>
                                        @endif
                                    @endif

                                    @if($child->pending_password)
                                        <div class="mb-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                                            <p class="text-xs text-yellow-800 font-bold">🔒 Password Change Requested</p>
                                            <p class="text-[10px] text-yellow-700 mt-1">Awaiting doctor approval. Old password is still active.</p>
                                        </div>
                                    @endif

                                    <div class="flex gap-2 mt-4">
                                        <a href="{{ route('parent.child.progress', $child->id) }}" class="flex-1 py-2 text-center bg-indigo-50 text-indigo-700 font-bold rounded-lg hover:bg-indigo-100 transition text-sm">
                                            View Progress
                                        </a>
                                        <a href="{{ route('parent.child.report', $child->id) }}" class="flex-1 py-2 text-center bg-blue-50 text-blue-700 font-bold rounded-lg hover:bg-blue-100 transition text-sm flex items-center justify-center gap-1">
                                            📊 Report
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    
                    <hr class="my-10 border-gray-200 dark:border-gray-700">

                    {{-- Subscription & Payment Section --}}
                    <div class="mb-6 flex justify-between items-center">
                        <h3 class="text-2xl font-bold text-gray-800 dark:text-white">💳 Subscription Management</h3>
                        <span class="px-3 py-1 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-full text-sm font-bold">Billing Cycle: Monthly</span>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 md:p-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                            <div>
                                <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Premium Access Plan</h4>
                                <p class="text-gray-600 dark:text-gray-400 mb-6">Unlock all premium videos, advanced games, and detailed analytics reports for all your registered children.</p>
                                
                                <div class="space-y-3 mb-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-6 h-6 rounded-full bg-green-100 text-green-600 flex items-center justify-center font-bold text-sm">✓</div>
                                        <span class="text-gray-700 dark:text-gray-300">Unlimited Activity Access</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <div class="w-6 h-6 rounded-full bg-green-100 text-green-600 flex items-center justify-center font-bold text-sm">✓</div>
                                        <span class="text-gray-700 dark:text-gray-300">Direct Doctor Messaging</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <div class="w-6 h-6 rounded-full bg-green-100 text-green-600 flex items-center justify-center font-bold text-sm">✓</div>
                                        <span class="text-gray-700 dark:text-gray-300">Advanced Progress Analytics</span>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-indigo-50 dark:bg-gray-700/50 p-6 rounded-2xl border border-indigo-100 dark:border-gray-600 text-center">
                                <p class="text-gray-500 dark:text-gray-400 font-bold mb-2">Current Status</p>
                                @php
                                    // Check if any child is paid
                                    $hasPremium = $children->where('payment_status', 'paid')->count() > 0;
                                    $hasPending = \App\Models\Payment::where('parent_id', \Illuminate\Support\Facades\Auth::id())->where('status', 'pending')->exists();
                                @endphp

                                @if($hasPremium)
                                    <h4 class="text-3xl font-extrabold text-green-600 mb-2">Active</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">Your premium features are currently active.</p>
                                    <a href="{{ route('parent.billing') }}" class="block w-full text-center py-3 bg-white dark:bg-gray-800 text-gray-800 dark:text-white font-bold rounded-xl border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 transition shadow-sm mb-3">
                                        View Payment History
                                    </a>
                                    <form action="{{ route('parent.payment.checkoutAll') }}" method="GET">
                                        <button type="submit" class="text-xs text-gray-500 hover:text-indigo-600 underline text-center w-full">Force Renew / Transfer Again</button>
                                    </form>
                                @elseif($hasPending)
                                    <h4 class="text-3xl font-extrabold text-yellow-600 mb-2">Pending Review</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">Your transfer receipt is being verified by the administration.</p>
                                    <a href="{{ route('parent.billing') }}" class="block w-full text-center py-3 bg-yellow-50 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-200 font-bold rounded-xl border border-yellow-200 dark:border-yellow-800 hover:bg-yellow-100 dark:hover:bg-yellow-900/50 transition shadow-sm">
                                        Track Request Status
                                    </a>
                                @else
                                    <h4 class="text-3xl font-extrabold text-gray-800 dark:text-white mb-2">$29.99<span class="text-lg text-gray-500 font-normal">/mo</span></h4>
                                    <p class="text-sm text-gray-500 mb-6">Unlock full access to the platform for all your children.</p>
                                    
                                    <a href="{{ route('parent.payment.checkoutAll') }}" class="block w-full text-center py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-md transition">
                                        Subscribe & Unlock All
                                    </a>

                                    <p class="text-xs text-center text-gray-400 mt-4">Manual Verification Available</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
