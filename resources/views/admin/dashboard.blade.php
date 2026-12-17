<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6">📊 System Overview</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <!-- Parents Card -->
                        <div class="bg-white p-6 rounded-xl shadow border-l-4 border-indigo-500">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-gray-500 uppercase font-bold">Parents</p>
                                    <h4 class="text-3xl font-bold text-indigo-600">{{ $stats['parents'] }}</h4>
                                </div>
                                <div class="text-3xl">👨‍👩‍👧‍👦</div>
                            </div>
                        </div>

                        <!-- Verified Doctors Card -->
                        <div class="bg-white p-6 rounded-xl shadow border-l-4 border-green-500">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-gray-500 uppercase font-bold">Verified Doctors</p>
                                    <h4 class="text-3xl font-bold text-green-600">{{ $stats['doctors'] }}</h4>
                                </div>
                                <div class="text-3xl">👨‍⚕️</div>
                            </div>
                        </div>

                        <!-- Pending Doctors Card -->
                        <a href="{{ route('admin.doctors.pending') }}"
                            class="bg-white p-6 rounded-xl shadow border-l-4 border-red-500 hover:bg-red-50 transition">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-gray-500 uppercase font-bold">Pending Applications</p>
                                    <h4 class="text-3xl font-bold text-red-600">{{ $stats['pending_doctors'] }}</h4>
                                </div>
                                <div class="text-3xl">⏳</div>
                            </div>
                        </a>

                        <!-- Children Card -->
                        <div class="bg-white p-6 rounded-xl shadow border-l-4 border-yellow-500">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-gray-500 uppercase font-bold">Children</p>
                                    <h4 class="text-3xl font-bold text-yellow-600">{{ $stats['children'] }}</h4>
                                </div>
                                <div class="text-3xl">👶</div>
                            </div>
                        </div>

                        <!-- Total Revenue Card -->
                        <div class="bg-white p-6 rounded-xl shadow border-l-4 border-green-600">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-gray-500 uppercase font-bold">Total Revenue</p>
                                    <h4 class="text-3xl font-bold text-green-700">${{ number_format($stats['total_revenue'], 2) }}</h4>
                                </div>
                                <div class="text-3xl">💰</div>
                            </div>
                        </div>

                        <!-- Active Subscriptions Card -->
                        <div class="bg-white p-6 rounded-xl shadow border-l-4 border-blue-500">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-gray-500 uppercase font-bold">Active Subs</p>
                                    <h4 class="text-3xl font-bold text-blue-600">{{ $stats['active_subscriptions'] }}</h4>
                                </div>
                                <div class="text-3xl">💳</div>
                            </div>
                        </div>

                        <!-- Activities Card -->
                        <a href="{{ route('admin.activities.index') }}"
                            class="bg-white p-6 rounded-xl shadow border-l-4 border-purple-500 hover:bg-purple-50 transition">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-gray-500 uppercase font-bold">Activities</p>
                                    <h4 class="text-3xl font-bold text-purple-600">{{ $stats['activities'] }}</h4>
                                </div>
                                <div class="text-3xl text-purple-500">
                                    <i data-lucide="gamepad-2" class="w-8 h-8"></i>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                        {{-- Popular Activities --}}
                        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                            <div class="p-4 bg-gray-50 border-b border-gray-100 flex justify-between items-center">
                                <h4 class="font-bold text-gray-700">🔥 Popular Activities</h4>
                            </div>
                            <div class="p-4">
                                @php
                                    $topActivities = \App\Models\ActivityLog::selectRaw('activity_id, COUNT(*) as count')
                                        ->with('activity')
                                        ->groupBy('activity_id')
                                        ->orderBy('count', 'desc')
                                        ->limit(5)
                                        ->get();
                                @endphp
                                <div class="space-y-4">
                                    @foreach($topActivities as $log)
                                        <div class="flex justify-between items-center p-3 hover:bg-gray-50 rounded-lg transition">
                                            <div class="flex items-center gap-3">
                                                <span class="w-8 h-8 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center font-bold text-xs">{{ $loop->iteration }}</span>
                                                <span class="font-semibold text-gray-800">{{ $log->activity->title }}</span>
                                            </div>
                                            <span class="text-sm text-gray-500 font-bold">{{ $log->count }} plays</span>
                                        </div>
                                    @endforeach
                                    @if($topActivities->isEmpty())
                                        <p class="text-center text-gray-500 py-4 italic">No activity data yet.</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Recent Payments --}}
                        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                            <div class="p-4 bg-gray-50 border-b border-gray-100 flex justify-between items-center">
                                <h4 class="font-bold text-gray-700">💳 Recent Payments</h4>
                                <a href="{{ route('admin.payments.pending') }}" class="text-xs font-bold text-indigo-600 hover:underline">View All & Verify</a>
                            </div>
                            <div class="p-0">
                                @php
                                    $recentPayments = \App\Models\Payment::with('parent', 'child')->latest()->limit(5)->get();
                                @endphp
                                <table class="w-full text-left text-sm">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="p-3 font-bold text-gray-500 uppercase tracking-wider">User/Child</th>
                                            <th class="p-3 font-bold text-gray-500 uppercase tracking-wider">Amount</th>
                                            <th class="p-3 font-bold text-gray-500 uppercase tracking-wider">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @foreach($recentPayments as $payment)
                                            <tr>
                                                <td class="p-3">
                                                    <div class="font-bold text-gray-900">{{ $payment->parent->name ?? 'Guest' }}</div>
                                                    <div class="text-[10px] text-gray-500">For: {{ $payment->child->name ?? 'N/A' }}</div>
                                                </td>
                                                <td class="p-3 font-bold text-green-600">${{ $payment->amount }}</td>
                                                <td class="p-3">
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $payment->status === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                                        {{ $payment->status }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                @if($recentPayments->isEmpty())
                                    <p class="text-center text-gray-500 py-4 italic">No payments recorded yet.</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                        <div class="p-4 bg-gray-50 border-b border-gray-100">
                            <h4 class="font-bold text-gray-700">⚡ Quick Actions</h4>
                        </div>
                        <div class="p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <a href="{{ route('admin.users') }}"
                                class="relative p-3 bg-indigo-50 text-indigo-700 rounded-lg hover:bg-indigo-100 font-semibold transition flex items-center justify-center gap-2">
                                <span>Manage Users</span>
                                @if($stats['pending_doctors'] > 0)
                                    <span
                                        class="flex h-5 w-5 items-center justify-center rounded-full bg-red-500 text-[10px] font-bold text-white shadow-sm animate-pulse">
                                        {{ $stats['pending_doctors'] }}
                                    </span>
                                @endif
                            </a>

                            <a href="{{ route('admin.payments.pending') }}"
                                class="relative p-3 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 font-semibold transition flex items-center justify-center gap-2">
                                <i data-lucide="check-circle" class="w-4 h-4"></i>
                                <span>Review Payments</span>
                                @if($stats['pending_payments'] > 0)
                                    <span
                                        class="flex h-5 w-5 items-center justify-center rounded-full bg-red-500 text-[10px] font-bold text-white shadow-sm animate-pulse">
                                        {{ $stats['pending_payments'] }}
                                    </span>
                                @endif
                            </a>

                            <a href="{{ route('admin.activities.create') }}"
                                class="p-3 bg-purple-50 text-purple-700 rounded-lg hover:bg-purple-100 font-semibold transition flex items-center justify-center gap-2">
                                <i data-lucide="plus" class="w-4 h-4"></i>
                                <span>Add New Activity</span>
                            </a>
                            <a href="{{ route('admin.settings.index') }}"
                                class="p-3 bg-gray-50 text-gray-700 rounded-lg hover:bg-gray-100 font-semibold transition flex items-center justify-center gap-2">
                                <i data-lucide="settings" class="w-4 h-4"></i>
                                <span>System Settings</span>
                            </a>
                            <a href="{{ route('admin.settings.email') }}"
                                class="p-3 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 font-semibold transition flex items-center justify-center gap-2">
                                <i data-lucide="mail" class="w-4 h-4"></i>
                                <span>Email Management</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>