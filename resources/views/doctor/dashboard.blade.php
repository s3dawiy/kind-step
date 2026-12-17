<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Doctor Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if(session('success'))
                        <div class="mb-4 font-medium text-sm text-green-600">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Pending Patients Section -->
                    <div class="mb-12">
                        <h3 class="text-xl font-bold text-gray-800 dark:text-gray-100 mb-4 flex items-center gap-2">
                            <span
                                class="p-2 bg-yellow-100 dark:bg-yellow-900 rounded-lg text-yellow-600 dark:text-yellow-400">⏳</span>
                            Pending Requests
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @forelse($pendingPatients as $patient)
                                <div
                                    class="bg-yellow-50 dark:bg-gray-700 p-6 rounded-xl shadow border border-yellow-200 dark:border-yellow-900/50">
                                    <div class="flex flex-col gap-4 mb-6">
                                        <!-- Child Details -->
                                        <div class="flex items-start gap-4 p-3 bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-yellow-100 dark:border-gray-700">
                                            <div class="w-12 h-12 bg-indigo-50 dark:bg-indigo-900/30 rounded-full flex items-center justify-center text-2xl flex-shrink-0">
                                                👶
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <h4 class="text-lg font-extrabold text-gray-900 dark:text-white truncate">{{ $patient->name }}</h4>
                                                <div class="grid grid-cols-2 gap-x-4 gap-y-1 mt-1">
                                                    <p class="text-xs text-gray-500"><span class="font-bold">Condition:</span> {{ $patient->condition }}</p>
                                                    <p class="text-xs text-gray-500"><span class="font-bold">Age:</span> {{ $patient->age }} years</p>
                                                    <p class="text-xs text-gray-500 col-span-2"><span class="font-bold">Username:</span> <span class="font-mono">{{ $patient->username }}</span></p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Parent Details -->
                                        <div class="flex items-start gap-4 p-3 bg-indigo-50/50 dark:bg-indigo-900/20 rounded-lg border border-indigo-100 dark:border-indigo-900/50">
                                            <div class="w-10 h-10 bg-white dark:bg-gray-800 rounded-full flex items-center justify-center text-xl shadow-sm flex-shrink-0">
                                                👨‍👩‍👦
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <h5 class="text-sm font-bold text-indigo-900 dark:text-indigo-300">Parent: {{ $patient->parent->name }}</h5>
                                                <div class="mt-2 space-y-1">
                                                    <p class="text-[11px] text-indigo-700 dark:text-indigo-400 flex items-center gap-1">
                                                        <span>📧</span> {{ $patient->parent->email }}
                                                    </p>
                                                    @if($patient->parent->phone)
                                                    <p class="text-[11px] text-indigo-700 dark:text-indigo-400 flex items-center gap-1">
                                                        <span>📞</span> {{ $patient->parent->phone }}
                                                    </p>
                                                    @endif
                                                    @if($patient->parent->address)
                                                    <p class="text-[11px] text-indigo-700 dark:text-indigo-400 flex items-center gap-1">
                                                        <span>🏠</span> {{ $patient->parent->address }}
                                                    </p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex gap-2" x-data="{ showReject: false }">
                                        <form action="{{ route('doctor.patients.approve', $patient->id) }}" method="POST"
                                            class="flex-1">
                                            @csrf
                                            <button type="submit"
                                                class="w-full py-2 bg-green-600 text-white font-bold rounded-lg hover:bg-green-700 transition text-sm">
                                                Approve
                                            </button>
                                        </form>
                                        <button @click="showReject = true"
                                            class="flex-1 py-2 bg-white dark:bg-gray-800 text-red-600 border border-red-200 dark:border-red-900 font-bold rounded-lg hover:bg-red-50 transition text-sm">
                                            Reject
                                        </button>

                                        <!-- Rejection Modal -->
                                        <template x-if="showReject">
                                            <div
                                                class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4">
                                                <div
                                                    class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl w-full max-w-md border border-gray-200 dark:border-gray-700">
                                                    <h3 class="text-lg font-bold mb-4 dark:text-white text-gray-900">
                                                        Rejection Reason</h3>
                                                    <form action="{{ route('doctor.patients.reject', $patient->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        <textarea name="rejection_reason" required
                                                            class="w-full rounded-lg border-gray-200 dark:bg-gray-700 dark:text-white dark:border-gray-600 mb-4"
                                                            placeholder="Why are you rejecting this request? (e.g., too many patients, wrong specialization)"></textarea>
                                                        <div class="flex gap-2">
                                                            <button type="button" @click="showReject = false"
                                                                class="flex-1 py-2 bg-gray-100 text-gray-700 rounded-lg">Cancel</button>
                                                            <button type="submit"
                                                                class="flex-1 py-2 bg-red-600 text-white rounded-lg font-bold">Confirm
                                                                Reject</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-500 text-sm col-span-full italic">No pending connection requests.</p>
                            @endforelse
                        </div>
                    </div>

                    <hr class="mb-12 border-gray-100 dark:border-gray-700">

                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
                            <span
                                class="p-2 bg-green-100 dark:bg-green-900 rounded-lg text-green-600 dark:text-green-400">🩹</span>
                            My Verified Patients
                        </h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse($patients as $patient)
                            <div class="bg-white dark:bg-gray-700 p-6 rounded-xl shadow-lg border border-gray-100 dark:border-gray-600 hover:shadow-xl transition"
                                x-data="{ showPlan: false }">
                                <div class="flex items-center gap-4 mb-4">
                                    <div
                                        class="w-12 h-12 bg-green-100 dark:bg-green-900 rounded-full flex items-center justify-center text-2xl">
                                        🤒
                                    </div>
                                    <div>
                                        <h4 class="text-lg font-bold text-gray-900 dark:text-white">{{ $patient->name }}
                                        </h4>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Condition: <span
                                                class="text-green-600 dark:text-green-400 font-bold">{{ $patient->condition }}</span>
                                        </p>
                                    </div>
                                </div>

                                <div class="space-y-3 mb-4">
                                    <div class="flex justify-between text-xs">
                                        <span class="text-gray-500 dark:text-gray-400">Payment Status</span>
                                        <span
                                            class="font-bold {{ $patient->payment_status === 'paid' ? 'text-green-600' : 'text-red-500' }}">
                                            {{ strtoupper($patient->payment_status) }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between text-xs">
                                        <span class="text-gray-500 dark:text-gray-400">Access Until</span>
                                        <span class="font-bold text-gray-700 dark:text-gray-300">
                                            {{ $patient->access_expiry ? $patient->access_expiry->format('Y-m-d') : 'Not Set' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="flex gap-2">
                                    <a href="{{ route('doctor.patients.history', $patient->id) }}"
                                        class="flex-1 text-center py-2 bg-green-50 dark:bg-gray-800 text-green-700 dark:text-green-400 font-bold rounded-lg hover:bg-green-100 transition text-sm">
                                        History
                                    </a>
                                    <button @click="showPlan = true"
                                        class="flex-1 py-2 bg-indigo-50 dark:bg-gray-800 text-indigo-700 dark:text-indigo-400 font-bold rounded-lg hover:bg-indigo-100 transition text-sm">
                                        Plan
                                    </button>
                                </div>

                                <!-- Plan Update Modal -->
                                <template x-if="showPlan">
                                    <div
                                        class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4">
                                        <div
                                            class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl w-full max-w-md border border-gray-200 dark:border-gray-700">
                                            <h3 class="text-lg font-bold mb-4 dark:text-white">Update Patient Plan</h3>
                                            <form action="{{ route('doctor.patients.update-plan', $patient->id) }}"
                                                method="POST">
                                                @csrf
                                                <div class="mb-4">
                                                    <label class="block text-sm font-medium mb-1 dark:text-gray-300">Amount
                                                        Paid (L.E)</label>
                                                    <input type="number" name="money_paid"
                                                        value="{{ $patient->money_paid }}" required min="0"
                                                        class="w-full rounded-lg border-gray-200 dark:bg-gray-700 dark:text-white dark:border-gray-600">
                                                </div>
                                                <div class="mb-6">
                                                    <label class="block text-sm font-medium mb-1 dark:text-gray-300">Access
                                                        Duration (Days)</label>
                                                    <input type="number" name="access_days" value="30" required min="1"
                                                        class="w-full rounded-lg border-gray-200 dark:bg-gray-700 dark:text-white dark:border-gray-600">
                                                </div>
                                                <div class="flex gap-2">
                                                    <button type="button" @click="showPlan = false"
                                                        class="flex-1 py-2 bg-gray-100 text-gray-700 rounded-lg">Cancel</button>
                                                    <button type="submit"
                                                        class="flex-1 py-2 bg-indigo-600 text-white rounded-lg font-bold">Update
                                                        Plan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        @empty
                            <p class="text-gray-500 text-sm col-span-full italic">No verified patients yet.</p>
                        @endforelse
                    </div>
                    <!-- Add Patient List, Verification Status here -->
                </div>
            </div>
        </div>
    </div>
</x-app-layout>